<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\AttendanceCorrection;
use App\Services\AppNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class AttendanceCorrectionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $perPage = in_array($request->integer('per_page'), [5, 10, 15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 10;

        $corrections = AttendanceCorrection::where('user_id', auth()->id())
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('karyawan.attendance-corrections.index', [
            'corrections' => $corrections,
            'status' => $status,
            'perPage' => $perPage,
        ]);
    }

    public function create()
    {
        return view('karyawan.attendance-corrections.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date', 'before_or_equal:today'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $checkIn = $data['check_in_time'] ?? null;
        $checkOut = $data['check_out_time'] ?? null;

        if (! $checkIn && ! $checkOut) {
            throw ValidationException::withMessages([
                'check_in_time' => __('ui.at_least_one_time_required'),
            ]);
        }

        $date = Carbon::parse($data['date'])->toDateString();

        $duplicate = AttendanceCorrection::where('user_id', auth()->id())
            ->whereDate('date', $date)
            ->where('status', 'pending')
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'date' => __('ui.attendance_correction_pending_exists'),
            ]);
        }

        $correction = AttendanceCorrection::create([
            'user_id' => auth()->id(),
            'date' => $date,
            'check_in_time' => $checkIn,
            'check_out_time' => $checkOut,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        \App\Models\AuditLog::log('attendance_correction_requested', 'AttendanceCorrection', $correction->id, null, $correction->toArray());

        AppNotificationService::sendToRoles(
            ['admin', 'direksi'],
            __('ui.attendance_correction_notification_title'),
            __('ui.attendance_correction_notification_message', [
                'name' => auth()->user()->name,
                'date' => $correction->date->format('d/m/Y'),
            ]),
            route('admin.attendance-corrections.index'),
            'info',
            auth()->id()
        );

        return redirect()
            ->route('karyawan.attendance.corrections.index')
            ->with('success', __('ui.attendance_correction_submitted'));
    }

    public function destroy(AttendanceCorrection $correction)
    {
        abort_unless((int) $correction->user_id === (int) auth()->id(), 403);
        abort_unless($correction->isPending(), 403);

        $correction->delete();

        \App\Models\AuditLog::log('attendance_correction_deleted', 'AttendanceCorrection', $correction->id);

        return redirect()
            ->route('karyawan.attendance.corrections.index')
            ->with('success', __('ui.attendance_correction_deleted'));
    }
}
