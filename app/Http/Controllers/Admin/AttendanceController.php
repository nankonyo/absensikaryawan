<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceReason;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\Setting;
use App\Models\User;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $month = (string) $request->query('month', now()->format('Y-m'));
        $date = trim((string) $request->query('date'));
        $filterType = (string) $request->query('filter_type', '');
        $status = $request->query('status');
        $perPage = in_array($request->integer('per_page'), [5, 10, 15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 10;

        $query = Attendance::with(['user.department', 'user.employeeSetting', 'attendanceReason']);

        // Search by employee name or employee ID
        if ($search !== '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        if (! in_array($filterType, ['date', 'month'], true)) {
            $filterType = $date !== '' ? 'date' : 'month';
        }

        // Filter by selected mode only: exact date OR month/year.
        if ($filterType === 'date') {
            if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $query->whereDate('date', $date);
            }
        } elseif ($month !== '' && preg_match('/^(\d{4})-(\d{2})$/', $month, $matches)) {
            $query->whereYear('date', $matches[1])->whereMonth('date', $matches[2]);
        }

        // Filter by status
        if ($status) {
            $query->where('status', $status);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate($perPage)->withQueryString();
        $reasons = AttendanceReason::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $employees = User::query()
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'employee_id', 'email']);

        $leaveByUserDate = [];
        $pageAttendances = $attendances->getCollection();

        if ($pageAttendances->isNotEmpty()) {
            $dates = $pageAttendances->map(fn (Attendance $attendance) => $attendance->date->toDateString());
            $minDate = $dates->min();
            $maxDate = $dates->max();
            $userIds = $pageAttendances->pluck('user_id')->unique()->all();

            $leaves = Leave::with('leaveType')
                ->where('status', 'approved')
                ->whereIn('user_id', $userIds)
                ->whereDate('start_date', '<=', $maxDate)
                ->whereDate('end_date', '>=', $minDate)
                ->get();

            foreach ($leaves as $leave) {
                $from = Carbon::parse($leave->start_date)->startOfDay();
                $to = Carbon::parse($leave->end_date)->startOfDay();

                if ($from->lt(Carbon::parse($minDate))) {
                    $from = Carbon::parse($minDate);
                }

                if ($to->gt(Carbon::parse($maxDate))) {
                    $to = Carbon::parse($maxDate);
                }

                for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
                    $leaveByUserDate[$leave->user_id][$day->toDateString()] = $leave;
                }
            }
        }

        return view('admin.attendances.index', [
            'attendances' => $attendances,
            'search' => $search,
            'month' => $month,
            'date' => $date,
            'filterType' => $filterType,
            'status' => $status,
            'perPage' => $perPage,
            'reasons' => $reasons,
            'employees' => $employees,
            'leaveByUserDate' => $leaveByUserDate,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user' => ['required', 'integer', 'exists:users,id'],
            'date' => ['required', 'date'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'attendance_reason_id' => ['nullable', 'integer', 'exists:attendance_reasons,id'],
            'notes' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'in:valid,pending,invalid'],
        ]);

        if (empty($data['check_in_time']) && empty($data['check_out_time'])) {
            throw ValidationException::withMessages([
                'check_in_time' => __('ui.at_least_one_time_required'),
            ]);
        }

        $user = User::findOrFail($data['user']);
        $date = Carbon::parse($data['date'])->toDateString();

        if (Attendance::where('user_id', $user->id)->whereDate('date', $date)->exists()) {
            throw ValidationException::withMessages([
                'date' => __('ui.attendance_already_exists_for_date'),
            ]);
        }

        $attendance = $this->attendanceService->saveManualAttendance($user, [
            'date' => $date,
            'check_in_time' => $data['check_in_time'] ?? null,
            'check_out_time' => $data['check_out_time'] ?? null,
            'attendance_reason_id' => $data['attendance_reason_id'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => $data['status'] ?? 'valid',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_notes' => 'Absensi ditambahkan manual oleh admin/HRD.',
        ]);

        \App\Models\AuditLog::log('attendance_manual_created', 'Attendance', $attendance->id, null, $attendance->toArray());

        return back()->with('success', __('ui.attendance_created_success'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'attendance_reason_id' => ['nullable', 'integer', 'exists:attendance_reasons,id'],
            'notes' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'in:valid,pending,invalid'],
        ]);

        if (empty($data['check_in_time']) && empty($data['check_out_time'])) {
            throw ValidationException::withMessages([
                'check_in_time' => __('ui.at_least_one_time_required'),
            ]);
        }

        $date = Carbon::parse($data['date'])->toDateString();

        $duplicate = Attendance::where('user_id', $attendance->user_id)
            ->whereDate('date', $date)
            ->where('id', '!=', $attendance->id)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'date' => __('ui.attendance_already_exists_for_date'),
            ]);
        }

        $oldValues = $attendance->toArray();

        $attendance = $this->attendanceService->saveManualAttendance($attendance->user, [
            'date' => $date,
            'check_in_time' => $data['check_in_time'] ?? null,
            'check_out_time' => $data['check_out_time'] ?? null,
            'attendance_reason_id' => $data['attendance_reason_id'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => $data['status'] ?? $attendance->status,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_notes' => 'Absensi diubah manual oleh admin/HRD.',
        ], $attendance);

        \App\Models\AuditLog::log('attendance_manual_updated', 'Attendance', $attendance->id, $oldValues, $attendance->fresh()->toArray());

        return back()->with('success', __('ui.attendance_updated_success'));
    }

    public function updateReason(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'attendance_reason_id' => ['nullable', 'integer', 'exists:attendance_reasons,id'],
            'work_mode' => ['nullable', 'in:WFO,WFH,WFA'],
        ]);

        $reason = null;

        if (! empty($data['attendance_reason_id'])) {
            $reason = AttendanceReason::whereKey($data['attendance_reason_id'])->where('is_active', true)->first();
        }

        if (! $reason && ! empty($data['work_mode']) && $data['work_mode'] !== 'WFO') {
            $reason = AttendanceReason::firstOrCreate(
                ['name' => $data['work_mode']],
                ['is_active' => true]
            );
        }

        if (! $reason) {
            return back()->withErrors(['attendance_reason_id' => 'Alasan kehadiran wajib dipilih.']);
        }

        $oldValues = $attendance->toArray();
        $attendance->update([
            'attendance_reason_id' => $reason->id,
            'status' => 'valid',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_notes' => 'Mode absensi diubah admin menjadi '.$reason->name.'.',
        ]);

        \App\Models\AuditLog::log(
            'attendance_reason_updated',
            'Attendance',
            $attendance->id,
            $oldValues,
            $attendance->fresh()->toArray()
        );

        return back()->with('success', 'Mode absensi berhasil diubah ke '.$reason->name.'.');
    }

    public function bulkStore(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'work_mode' => ['required', 'in:WFO,WFH,WFA'],
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $reason = $data['work_mode'] === 'WFO'
            ? null
            : AttendanceReason::firstOrCreate(
                ['name' => $data['work_mode']],
                ['is_active' => true]
            );

        $date = Carbon::parse($data['date'])->toDateString();

        if (Holiday::isDayOff(Carbon::parse($date))) {
            return back()->with('error', __('ui.attendance_bulk_day_off', [
                'date' => Carbon::parse($date)->format('d-m-Y'),
                'name' => Holiday::dayOffName(Carbon::parse($date)),
            ]));
        }

        $checkInTime = Carbon::createFromFormat('H:i', (string) Setting::get('work_start_time', '08:00'))->format('H:i:s');
        $users = User::query()
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->whereIn('id', $data['user_ids'])
            ->whereHas('role', fn ($query) => $query->whereNotIn('name', ['admin', 'direksi']))
            ->get();

        $created = 0;
        $updated = 0;
        $skipped = 0;

        $leaveUserIds = Leave::query()
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->pluck('user_id')
            ->all();

        foreach ($users as $user) {
            if (in_array($user->id, $leaveUserIds, true)) {
                $skipped++;

                continue;
            }

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->first();

            $isNew = $attendance === null;

            if ($isNew) {
                $attendance = new Attendance([
                    'user_id' => $user->id,
                    'date' => $date,
                ]);
            }

            $attendance->attendance_reason_id = $reason?->id;
            $attendance->status = 'valid';
            $attendance->verified_by = auth()->id();
            $attendance->verified_at = now();
            $attendance->verification_notes = 'Absen massal admin: '.$data['work_mode'];

            if (! $attendance->check_in && ! $attendance->check_out) {
                $attendance->check_in = $checkInTime;
            }

            $attendance->save();

            $isNew ? $created++ : $updated++;
        }

        \App\Models\AuditLog::log('attendance_bulk_updated', 'Attendance', null, null, [
            'date' => $date,
            'work_mode' => $data['work_mode'],
            'user_ids' => $data['user_ids'],
            'created' => $created,
            'updated' => $updated,
            'skipped_leave' => $skipped,
        ]);

        return back()->with('success', __('ui.attendance_bulk_saved', [
            'mode' => $data['work_mode'],
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ]));
    }

    public function destroy(Attendance $attendance)
    {
        $oldValues = $attendance->toArray();

        $attendance->delete();

        \App\Models\AuditLog::log('attendance_deleted', 'Attendance', $attendance->id, $oldValues);

        return back()->with('success', __('ui.attendance_deleted_success'));
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:attendances,id'],
        ]);

        $attendances = Attendance::whereIn('id', $data['ids'])->get();
        $ids = $attendances->pluck('id')->all();

        foreach ($attendances as $attendance) {
            $attendance->delete();
        }

        \App\Models\AuditLog::log('attendance_bulk_deleted', 'Attendance', null, null, [
            'ids' => $ids,
            'count' => count($ids),
        ]);

        return back()->with('success', __('ui.attendance_bulk_deleted_success', ['count' => count($ids)]));
    }

    public function show(Attendance $attendance)
    {
        $attendance->load('user');

        return view('admin.attendances.show', compact('attendance'));
    }
}
