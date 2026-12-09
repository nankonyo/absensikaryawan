<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceVerificationController extends Controller
{
    public const CHECKLIST = [
        'lokasi' => 'Lokasi presensi sesuai',
        'foto' => 'Foto/selfie jelas',
        'alasan' => 'Alasan kehadiran valid',
        'waktu' => 'Waktu check-in/out wajar',
    ];

    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $status = in_array($status, ['all', 'pending', 'valid', 'invalid'], true) ? $status : 'pending';

        $attendances = $this->scopedQuery()
            ->with(['user.department', 'user.unit', 'attendanceReason', 'verifier'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $routePrefix = $request->routeIs('admin.*')
            ? 'admin.attendance-verifications'
            : 'atasan.attendance-verifications';

        return view('attendance-verifications.index', [
            'attendances' => $attendances,
            'status' => $status,
            'routePrefix' => $routePrefix,
        ]);
    }

    public function approve(Request $request, Attendance $attendance)
    {
        $this->authorizeVerification($attendance);

        $request->validate([
            'notes' => 'nullable|string|max:500',
            'checklist' => 'nullable|array',
        ]);

        $checked = array_keys(array_filter((array) $request->input('checklist', []), fn ($value) => (bool) $value));

        if ($checked === []) {
            $checked = array_keys(self::CHECKLIST);
        }

        $oldValues = $attendance->toArray();

        $attendance->update([
            'status' => 'valid',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_notes' => $request->notes,
            'verification_checklist' => json_encode(array_values($checked)),
        ]);

        \App\Models\AuditLog::log('attendance_verified', 'Attendance', $attendance->id, $oldValues, $attendance->toArray());

        return back()->with('success', __('ui.attendance_verified_success'));
    }

    public function bulkVerify(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $attendances = $this->scopedQuery()
            ->whereIn('id', $request->input('ids', []))
            ->where('status', 'pending')
            ->get();

        $checked = json_encode(array_keys(self::CHECKLIST));
        $count = 0;

        foreach ($attendances as $attendance) {
            $oldValues = $attendance->toArray();

            $attendance->update([
                'status' => 'valid',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'verification_checklist' => $checked,
            ]);

            \App\Models\AuditLog::log('attendance_verified', 'Attendance', $attendance->id, $oldValues, $attendance->toArray());
            $count++;
        }

        return back()->with('success', __('ui.attendance_bulk_verified_success', ['count' => $count]));
    }

    public function reject(Request $request, Attendance $attendance)
    {
        $this->authorizeVerification($attendance);

        $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $oldValues = $attendance->toArray();

        $attendance->update([
            'status' => 'invalid',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_notes' => $request->notes,
        ]);

        \App\Models\AuditLog::log('attendance_rejected', 'Attendance', $attendance->id, $oldValues, $attendance->toArray());

        return back()->with('success', __('ui.attendance_rejected_success'));
    }

    private function scopedQuery()
    {
        $user = auth()->user();

        return Attendance::query()
            ->when(
                ! $user->canVerifyAllAttendance(),
                fn ($query) => $query->whereIn('user_id', $user->descendantIds())
            );
    }

    private function authorizeVerification(Attendance $attendance): void
    {
        $user = auth()->user();

        abort_unless(
            $user->canVerifyAllAttendance()
                || in_array($attendance->user_id, $user->descendantIds(), true),
            403
        );

        abort_unless($attendance->isPending(), 403, __('ui.attendance_already_verified'));
    }
}
