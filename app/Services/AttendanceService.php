<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceReason;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AttendanceService
{
    public function __construct(
        protected GpsValidationService $gpsService,
        protected FaceRecognitionService $faceService
    ) {}

    /**
     * Process check-in
     */
    public function checkIn(User $user, array $data): array
    {
        // Validate if already checked in today
        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->first();

        if ($existing && $existing->check_in) {
            return [
                'success' => false,
                'message' => __('ui.already_checked_in'),
            ];
        }

        $workMode = $this->workMode($user);

        // WFO is bound to the office radius; WFH/WFA may attend from anywhere.
        $gpsValidation = $this->gpsService->validateLocation(
            $data['latitude'],
            $data['longitude']
        );

        if ($workMode !== 'WFO') {
            $gpsValidation['valid'] = true;
            $gpsValidation['message'] = __('ui.gps_valid');
        }

        $verification = $this->resolveVerification($user, $gpsValidation, $data, $existing);

        // WFH/WFA langsung valid tanpa menunggu approval, tetap memilih alasan & verifikasi wajah.
        if ($workMode !== 'WFO') {
            $verification['status'] = 'valid';
            $verification['reason_id'] = null;
        }

        if ($workMode !== 'WFO' && ($verification['status'] ?? null) === 'valid') {
            $selectedReason = ! empty($data['attendance_reason_id'])
                ? AttendanceReason::whereKey($data['attendance_reason_id'])->where('is_active', true)->first()
                : null;
            $modeReason = AttendanceReason::firstOrCreate(['name' => $workMode], ['is_active' => true]);
            $verification['reason_id'] = $selectedReason?->id ?? $verification['reason_id'] ?? $modeReason->id;
            $verification['notes'] = $data['notes'] ?? null;
        }

        if (isset($verification['error'])) {
            return [
                'success' => false,
                'message' => $verification['error'],
                'distance' => $verification['distance'] ?? $gpsValidation['distance'],
            ];
        }

        // Store photo from base64 data
        $photoPath = null;
        $faceScore = null;

        // Verifikasi wajah dilakukan di server (InsightFace). Skor dari
        // client tidak dipakai untuk keputusan akhir.
        if ($this->faceService->isEnabled() && empty($data['skip_face_verification'])) {
            $faceVerification = app(FaceVerificationService::class)->verify($user, $data['photo_data'] ?? null);

            if (! $faceVerification['success']) {
                return [
                    'success' => false,
                    'message' => $faceVerification['message'],
                    'score' => $faceVerification['score'] ?? null,
                ];
            }

            $faceScore = $faceVerification['score'] ?? null;
        }

        if (isset($data['photo_data'])) {
            $photoPath = $this->storePhotoFromBase64($data['photo_data'], 'check_in', $user->id);
        }

        // Calculate late duration
        $workStartTime = Setting::get('work_start_time', '08:00');
        $checkInTime = Carbon::now();
        $lateDuration = $this->calculateLateDuration($checkInTime, $workStartTime);

        // Create or update attendance
        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => Carbon::today(),
            ],
            [
                'check_in' => $checkInTime->format('H:i:s'),
                'check_in_latitude' => $data['latitude'],
                'check_in_longitude' => $data['longitude'],
                'check_in_photo' => $photoPath ?? null,
                'check_in_face_score' => $faceScore,
                'check_in_address' => $data['address'] ?? null,
                'late_duration' => $lateDuration,
                'status' => $verification['status'],
                'attendance_reason_id' => $verification['reason_id'],
                'notes' => $verification['notes'] ?? null,
            ]
        );

        // Log audit
        \App\Models\AuditLog::log('check_in', 'Attendance', $attendance->id, null, $attendance->toArray());

        return [
            'success' => true,
            'message' => $verification['status'] === 'pending'
                ? __('ui.check_in_pending')
                : __('ui.check_in_success'),
            'attendance' => $attendance,
            'late_duration' => $lateDuration,
            'work_mode' => $workMode,
        ];
    }

    /**
     * Process check-out
     */
    public function checkOut(User $user, array $data): array
    {
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->first();

        if ($attendance && $attendance->check_out) {
            return [
                'success' => false,
                'message' => __('ui.already_checked_out'),
            ];
        }

        $workMode = $this->workMode($user);

        // WFO is bound to the office radius; WFH/WFA may attend from anywhere.
        $gpsValidation = $this->gpsService->validateLocation(
            $data['latitude'],
            $data['longitude']
        );

        if ($workMode !== 'WFO') {
            $gpsValidation['valid'] = true;
            $gpsValidation['message'] = __('ui.gps_valid');
        }

        $verification = $this->resolveVerification($user, $gpsValidation, $data, $attendance);

        // WFH/WFA langsung valid tanpa menunggu approval, tetap memilih alasan & verifikasi wajah.
        if ($workMode !== 'WFO') {
            $verification['status'] = 'valid';
            $verification['reason_id'] = null;
        }

        if ($workMode !== 'WFO' && ($verification['status'] ?? null) === 'valid') {
            $selectedReason = ! empty($data['attendance_reason_id'])
                ? AttendanceReason::whereKey($data['attendance_reason_id'])->where('is_active', true)->first()
                : null;
            $modeReason = AttendanceReason::firstOrCreate(['name' => $workMode], ['is_active' => true]);
            $verification['reason_id'] = $selectedReason?->id ?? $verification['reason_id'] ?? $modeReason->id;
            $verification['notes'] = $data['notes'] ?? null;
        }

        if (isset($verification['error'])) {
            return [
                'success' => false,
                'message' => $verification['error'],
                'distance' => $verification['distance'] ?? $gpsValidation['distance'],
            ];
        }

        // Store photo from base64 data
        $photoPath = null;
        $faceScore = null;

        // Verifikasi wajah dilakukan di server (InsightFace). Skor dari
        // client tidak dipakai untuk keputusan akhir. WFO wajib verifikasi;
        // WFH/WFA juga verifikasi wajah saat submit.
        $faceRequired = $workMode === 'WFO' || empty($data['skip_face_verification']);

        if ($this->faceService->isEnabled() && $faceRequired) {
            $faceVerification = app(FaceVerificationService::class)->verify($user, $data['photo_data'] ?? null);

            if (! $faceVerification['success']) {
                return [
                    'success' => false,
                    'message' => $faceVerification['message'],
                    'score' => $faceVerification['score'] ?? null,
                ];
            }

            $faceScore = $faceVerification['score'] ?? null;
        }

        if (isset($data['photo_data'])) {
            $photoPath = $this->storePhotoFromBase64($data['photo_data'], 'check_out', $user->id);
        }

        // Calculate work duration and early leave
        $checkOutTime = Carbon::now();
        $workEndTime = Setting::get('work_end_time', '17:00');
        $workDuration = $attendance && $attendance->check_in
            ? $this->calculateWorkDuration($attendance->check_in, $checkOutTime)
            : null;
        $earlyLeaveDuration = $this->calculateEarlyLeaveDuration($checkOutTime, $workEndTime);

        // Update or create attendance (check-out is allowed without check-in)
        $values = [
            'check_out' => $checkOutTime->format('H:i:s'),
            'check_out_latitude' => $data['latitude'],
            'check_out_longitude' => $data['longitude'],
            'check_out_photo' => $photoPath ?? null,
            'check_out_face_score' => $faceScore,
            'check_out_address' => $data['address'] ?? null,
            'work_duration' => $workDuration,
            'early_leave_duration' => $earlyLeaveDuration,
            'status' => $verification['status'],
            'attendance_reason_id' => $verification['reason_id'],
            'notes' => $verification['notes'] ?? $attendance?->notes,
        ];

        if ($attendance) {
            $oldValues = $attendance->toArray();
            $attendance->update($values);
        } else {
            $oldValues = null;
            $attendance = Attendance::create($values + [
                'user_id' => $user->id,
                'date' => Carbon::today(),
            ]);
        }

        // Log audit
        \App\Models\AuditLog::log('check_out', 'Attendance', $attendance->id, $oldValues, $attendance->toArray());

        return [
            'success' => true,
            'message' => $verification['status'] === 'pending'
                ? __('ui.check_out_pending')
                : __('ui.check_out_success'),
            'attendance' => $attendance,
            'work_duration' => $workDuration,
            'work_mode' => $workMode,
        ];
    }

    /**
     * Decide whether an attendance is valid or must wait for verification.
     */
    protected function resolveVerification(User $user, array $gpsValidation, array $data, ?Attendance $existing = null): array
    {
        if ($gpsValidation['valid']) {
            $status = match ($existing?->status) {
                'pending' => 'pending',
                'invalid' => 'invalid',
                default => 'valid',
            };

            return [
                'status' => $status,
                'reason_id' => $status === 'pending' ? $existing?->attendance_reason_id : null,
            ];
        }

        // No active office means distance cannot be evaluated; keep the old hard error.
        if (($gpsValidation['distance'] ?? null) === null) {
            return ['error' => $gpsValidation['message'], 'distance' => null];
        }

        $reason = null;
        $reasonId = $data['attendance_reason_id'] ?? null;

        if ($reasonId) {
            $reason = AttendanceReason::whereKey($reasonId)->where('is_active', true)->first();
        }

        if (! $reason && $existing?->attendance_reason_id) {
            $reason = $existing->attendanceReason;
        }

        if ($this->isOutsideZoneExempt($user)) {
            return [
                'status' => 'valid',
                'reason_id' => $reason?->id,
                'notes' => $data['notes'] ?? null,
            ];
        }

        if (! $reason) {
            return [
                'error' => __('ui.attendance_reason_required'),
                'distance' => $gpsValidation['distance'],
            ];
        }

        return [
            'status' => 'pending',
            'reason_id' => $reason->id,
            'notes' => $data['notes'] ?? null,
        ];
    }

    /**
     * Employee work mode. Unknown values fall back to the strict WFO mode.
     */
    public function workMode(User $user, ?Carbon $date = null): string
    {
        $mode = strtoupper((string) ($user->employeeSetting?->work_mode ?? 'WFO'));
        $mode = in_array($mode, ['WFO', 'WFH', 'WFA'], true) ? $mode : 'WFO';

        // Karyawan yang statusnya WFH/WFA bebas dan tidak diubah oleh jadwal mingguan.
        if ($mode !== 'WFO') {
            return $mode;
        }

        $date = $date ?: Carbon::now();
        $weeklyModes = Setting::get('weekly_work_modes', []);

        if (is_string($weeklyModes)) {
            $weeklyModes = json_decode($weeklyModes, true) ?: [];
        }

        $weeklyMode = strtoupper((string) (is_array($weeklyModes) ? ($weeklyModes[$date->isoWeekday()] ?? '') : ''));

        if (in_array($weeklyMode, ['WFO', 'WFH', 'WFA'], true)) {
            return $weeklyMode;
        }

        return 'WFO';
    }

    protected function isOutsideZoneExempt(User $user): bool
    {
        $roles = Setting::get('outside_zone_exempt_roles', ['General Manager', 'sekretaris']);

        if (is_string($roles)) {
            $roles = json_decode($roles, true) ?: [];
        }

        $normalize = fn (?string $value): string => str_replace([' ', '_'], '-', strtolower(trim((string) $value)));
        $roleName = $normalize($user->role?->name);

        if ($roleName === '') {
            return false;
        }

        foreach ((array) $roles as $role) {
            if ($normalize((string) $role) === $roleName) {
                return true;
            }
        }

        return false;
    }

    /**
     * Store photo from base64 data
     */
    protected function storePhotoFromBase64(string $base64Data, string $type, int $userId): string
    {
        // Remove data URI prefix (jpeg/png/heic, etc.)
        $image = preg_replace('#^data:image/[a-zA-Z0-9.+-]+;base64,#', '', $base64Data);
        $image = str_replace(' ', '+', $image);
        $imageData = base64_decode($image);

        // Generate unique filename
        $filename = $type.'_'.$userId.'_'.time().'.jpg';
        $path = 'attendance/'.$type.'/'.$filename;

        // Store file
        Storage::disk('public')->put($path, $imageData);

        return $path;
    }

    /**
     * Calculate late duration in minutes
     */
    protected function calculateLateDuration(Carbon $checkIn, string $workStartTime): int
    {
        $startTime = Carbon::createFromFormat('H:i', $workStartTime);
        $tolerance = Setting::get('late_tolerance', 15); // minutes

        if ($checkIn->lessThanOrEqualTo($startTime->copy()->addMinutes($tolerance))) {
            return 0;
        }

        return $checkIn->diffInMinutes($startTime, true);
    }

    /**
     * Calculate work duration in minutes
     */
    protected function calculateWorkDuration(string $checkIn, Carbon $checkOut): int
    {
        // Parse check_in - it could be datetime or time only
        $start = Carbon::parse($checkIn);

        return $checkOut->diffInMinutes($start, true);
    }

    /**
     * Calculate early leave duration in minutes
     */
    protected function calculateEarlyLeaveDuration(Carbon $checkOut, string $workEndTime): int
    {
        $endTime = Carbon::createFromFormat('H:i', $workEndTime);

        if ($checkOut->greaterThanOrEqualTo($endTime)) {
            return 0;
        }

        return $endTime->diffInMinutes($checkOut, true);
    }

    /**
     * Create or update an attendance record with manually chosen date and times.
     */
    public function saveManualAttendance(User $user, array $data, ?Attendance $attendance = null): Attendance
    {
        $attendance ??= new Attendance(['user_id' => $user->id]);

        $date = Carbon::parse($data['date'])->toDateString();
        $checkIn = $this->normalizeManualTime($data['check_in_time'] ?? null);
        $checkOut = $this->normalizeManualTime($data['check_out_time'] ?? null);

        $workStart = (string) Setting::get('work_start_time', '08:00');
        $workEnd = (string) Setting::get('work_end_time', '17:00');

        $attendance->user_id = $user->id;
        $attendance->date = $date;
        $attendance->check_in = $checkIn;
        $attendance->check_out = $checkOut;

        $lateDuration = 0;
        $workDuration = null;
        $earlyLeaveDuration = 0;

        if ($checkIn) {
            $checkInAt = Carbon::parse($date.' '.$checkIn);
            $startAt = Carbon::parse($date.' '.$workStart);
            $tolerance = (int) Setting::get('late_tolerance', 15);

            if ($checkInAt->greaterThan($startAt->copy()->addMinutes($tolerance))) {
                $lateDuration = $startAt->diffInMinutes($checkInAt, true);
            }
        }

        if ($checkIn && $checkOut) {
            $checkInAt = Carbon::parse($date.' '.$checkIn);
            $checkOutAt = Carbon::parse($date.' '.$checkOut);

            if ($checkOutAt->lessThan($checkInAt)) {
                $checkOutAt->addDay();
            }

            $workDuration = $checkOutAt->diffInMinutes($checkInAt, true);
        }

        if ($checkOut) {
            $checkOutAt = Carbon::parse($date.' '.$checkOut);
            $endAt = Carbon::parse($date.' '.$workEnd);

            if ($checkOutAt->lessThan($endAt)) {
                $earlyLeaveDuration = $endAt->diffInMinutes($checkOutAt, true);
            }
        }

        $attendance->late_duration = $lateDuration;
        $attendance->work_duration = $workDuration;
        $attendance->early_leave_duration = $earlyLeaveDuration;
        $attendance->status = $data['status'] ?? 'valid';

        if (array_key_exists('attendance_reason_id', $data)) {
            $attendance->attendance_reason_id = $data['attendance_reason_id'] ?: null;
        }

        if (array_key_exists('notes', $data)) {
            $attendance->notes = $data['notes'];
        }

        if (array_key_exists('verified_by', $data)) {
            $attendance->verified_by = $data['verified_by'];
        }

        if (array_key_exists('verified_at', $data)) {
            $attendance->verified_at = $data['verified_at'];
        }

        if (array_key_exists('verification_notes', $data)) {
            $attendance->verification_notes = $data['verification_notes'];
        }

        $attendance->save();

        return $attendance;
    }

    protected function normalizeManualTime(?string $time): ?string
    {
        $time = trim((string) $time);

        if ($time === '') {
            return null;
        }

        return strlen($time) === 5 ? $time.':00' : $time;
    }

    /**
     * Get user attendance history
     */
    public function getUserAttendanceHistory(User $user, ?string $month = null, int $perPage = 10, ?string $status = null)
    {
        $query = Attendance::where('user_id', $user->id);

        if ($month) {
            $date = Carbon::createFromFormat('Y-m', $month);
            $query->whereYear('date', $date->year)
                ->whereMonth('date', $date->month);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('date', 'desc')->paginate($perPage)->withQueryString();
    }
}
