<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\AttendanceReason;
use App\Models\Holiday;
use App\Models\Leave;
use App\Services\AppNotificationService;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceCorrectionController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $perPage = in_array($request->integer('per_page'), [5, 10, 15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 10;

        $corrections = AttendanceCorrection::with(['user.department', 'reviewer'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('employee_id', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $employees = \App\Models\User::query()
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->whereHas('role', fn ($query) => $query->whereNotIn('name', ['admin', 'direksi']))
            ->orderBy('name')
            ->get(['id', 'name', 'employee_id', 'email']);

        return view('admin.attendance-corrections.index', [
            'corrections' => $corrections,
            'search' => $search,
            'status' => $status,
            'perPage' => $perPage,
            'reasons' => AttendanceReason::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'employees' => $employees,
        ]);
    }

    public function manualRangeStore(Request $request)
    {
        $data = $request->validate([
            'user' => ['nullable', 'integer', 'exists:users,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'work_mode' => ['required', 'in:WFO,WFH,WFA'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (empty($data['check_in_time']) && empty($data['check_out_time'])) {
            throw ValidationException::withMessages([
                'check_in_time' => __('ui.at_least_one_time_required'),
            ]);
        }

        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->startOfDay();

        if ($start->diffInDays($end) > 31) {
            throw ValidationException::withMessages([
                'end_date' => __('ui.manual_attendance_max_range'),
            ]);
        }

        $reason = $data['work_mode'] === 'WFO'
            ? null
            : AttendanceReason::firstOrCreate(
                ['name' => $data['work_mode']],
                ['is_active' => true]
            );

        $employees = \App\Models\User::query()
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->whereHas('role', fn ($query) => $query->whereNotIn('name', ['admin', 'direksi']))
            ->when(! empty($data['user']), fn ($query) => $query->whereKey($data['user']))
            ->get();

        if (! empty($data['user']) && $employees->isEmpty()) {
            throw ValidationException::withMessages([
                'user' => __('ui.select_employee_invalid'),
            ]);
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $skippedDays = 0;

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (Holiday::isDayOff($date)) {
                $skippedDays++;

                continue;
            }

            $dateString = $date->toDateString();

            $leaveUserIds = Leave::query()
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $dateString)
                ->whereDate('end_date', '>=', $dateString)
                ->pluck('user_id')
                ->all();

            foreach ($employees as $employee) {
                if (in_array($employee->id, $leaveUserIds, true)) {
                    $skipped++;

                    continue;
                }

                $attendance = Attendance::where('user_id', $employee->id)
                    ->whereDate('date', $dateString)
                    ->first();

                $isNew = $attendance === null;
                $currentCheckIn = $attendance?->check_in
                    ? Carbon::parse($attendance->check_in)->format('H:i')
                    : null;
                $currentCheckOut = $attendance?->check_out
                    ? Carbon::parse($attendance->check_out)->format('H:i')
                    : null;

                $this->attendanceService->saveManualAttendance(
                    $employee,
                    [
                        'date' => $dateString,
                        'check_in_time' => $currentCheckIn ?: ($data['check_in_time'] ?? null),
                        'check_out_time' => $currentCheckOut ?: ($data['check_out_time'] ?? null),
                        'attendance_reason_id' => $reason?->id ?? $attendance?->attendance_reason_id,
                        'notes' => $data['notes'] ?? $attendance?->notes,
                        'status' => 'valid',
                        'verified_by' => auth()->id(),
                        'verified_at' => now(),
                        'verification_notes' => 'Tambah absen manual massal oleh admin/HRD.',
                    ],
                    $attendance
                );

                $isNew ? $created++ : $updated++;
            }
        }

        \App\Models\AuditLog::log('attendance_manual_created', 'Attendance', null, null, [
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'work_mode' => $data['work_mode'],
            'created' => $created,
            'updated' => $updated,
            'skipped_leave' => $skipped,
            'skipped_days' => $skippedDays,
        ]);

        return back()->with('success', __('ui.manual_attendance_saved', [
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
            'skipped_days' => $skippedDays,
        ]));
    }

    public function approve(Request $request, AttendanceCorrection $correction)
    {
        if (! $correction->isPending()) {
            return back()->with('error', __('ui.attendance_correction_already_processed'));
        }

        $data = $request->validate([
            'date' => ['required', 'date'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'attendance_reason_id' => ['nullable', 'integer', 'exists:attendance_reasons,id'],
            'review_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (empty($data['check_in_time']) && empty($data['check_out_time'])) {
            throw ValidationException::withMessages([
                'check_in_time' => __('ui.at_least_one_time_required'),
            ]);
        }

        $date = Carbon::parse($data['date'])->toDateString();
        $attendance = Attendance::where('user_id', $correction->user_id)
            ->whereDate('date', $date)
            ->first();

        $existingCheckIn = $attendance?->check_in
            ? Carbon::parse($attendance->check_in)->format('H:i')
            : null;
        $existingCheckOut = $attendance?->check_out
            ? Carbon::parse($attendance->check_out)->format('H:i')
            : null;

        $checkIn = $data['check_in_time'] ?? $existingCheckIn;
        $checkOut = $data['check_out_time'] ?? $existingCheckOut;

        $oldAttendance = $attendance?->toArray();
        $oldCorrection = $correction->toArray();

        DB::transaction(function () use ($correction, $data, $date, $attendance, $checkIn, $checkOut, $oldAttendance, $oldCorrection) {
            $attendance = $this->attendanceService->saveManualAttendance(
                $correction->user,
                [
                    'date' => $date,
                    'check_in_time' => $checkIn,
                    'check_out_time' => $checkOut,
                    'attendance_reason_id' => $data['attendance_reason_id'] ?? $attendance?->attendance_reason_id,
                    'notes' => $attendance?->notes ?: $correction->reason,
                    'status' => 'valid',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                    'verification_notes' => trim('Koreksi lupa absen disetujui: '.$correction->reason.(($data['review_notes'] ?? null) ? ' | '.$data['review_notes'] : '')),
                ],
                $attendance
            );

            $correction->update([
                'date' => $date,
                'check_in_time' => $checkIn,
                'check_out_time' => $checkOut,
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? null,
                'attendance_id' => $attendance->id,
            ]);

            \App\Models\AuditLog::log('attendance_manual_updated', 'Attendance', $attendance->id, $oldAttendance, $attendance->fresh()->toArray());
            \App\Models\AuditLog::log('attendance_correction_approved', 'AttendanceCorrection', $correction->id, $oldCorrection, $correction->fresh()->toArray());
        });

        AppNotificationService::send(
            [$correction->user_id],
            __('ui.attendance_correction_approved_title'),
            __('ui.attendance_correction_approved_message', ['date' => Carbon::parse($date)->format('d/m/Y')]),
            route('karyawan.attendance.corrections.index'),
            'approved'
        );

        return back()->with('success', __('ui.attendance_correction_approved_success'));
    }

    public function reject(Request $request, AttendanceCorrection $correction)
    {
        if (! $correction->isPending()) {
            return back()->with('error', __('ui.attendance_correction_already_processed'));
        }

        $data = $request->validate([
            'review_notes' => ['required', 'string', 'max:500'],
        ]);

        $oldValues = $correction->toArray();

        $correction->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_notes' => $data['review_notes'],
        ]);

        \App\Models\AuditLog::log('attendance_correction_rejected', 'AttendanceCorrection', $correction->id, $oldValues, $correction->fresh()->toArray());

        AppNotificationService::send(
            [$correction->user_id],
            __('ui.attendance_correction_rejected_title'),
            __('ui.attendance_correction_rejected_message', ['notes' => $data['review_notes']]),
            route('karyawan.attendance.corrections.index'),
            'rejected'
        );

        return back()->with('success', __('ui.attendance_correction_rejected_success'));
    }
}
