<?php

namespace App\Http\Controllers\Verifikasi;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public const CHECKLIST = [
        'data' => 'Data pengajuan sudah sesuai',
        'saldo' => 'Saldo cuti mencukupi',
        'lampiran' => 'Lampiran/dokumen lengkap',
        'jadwal' => 'Tidak bentrok dengan jadwal kerja',
    ];

    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $status = in_array($status, ['pending', 'approved', 'rejected'], true) ? $status : 'pending';

        $leaves = Leave::with('user.department', 'approver', 'verifier')
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('verifikasi.leaves.index', compact('leaves', 'status'));
    }

    public function show(Leave $leave)
    {
        $leave->load('user', 'approver', 'verifier');

        return view('verifikasi.leaves.show', [
            'leave' => $leave,
            'checklist' => self::CHECKLIST,
        ]);
    }

    public function approve(Request $request, Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', __('ui.leave_already_processed'));
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
            'checklist' => 'nullable|array',
        ]);

        $checked = array_keys(array_filter((array) $request->input('checklist', []), fn ($value) => (bool) $value));

        if ($checked === []) {
            $checked = array_keys(self::CHECKLIST);
        }

        $oldValues = $leave->toArray();

        $leave->update([
            'status' => 'approved',
            'approved_by' => $leave->approved_by ?? auth()->id(),
            'approved_at' => $leave->approved_at ?? now(),
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_checklist' => json_encode(array_values($checked)),
            'notes' => $request->input('notes', $leave->notes),
        ]);

        \App\Models\AuditLog::log('leave_approved', 'Leave', $leave->id, $oldValues, $leave->toArray());

        return redirect()
            ->route('verifikasi.leaves.index')
            ->with('success', __('ui.leave_verified_success'));
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $leaves = Leave::whereIn('id', $request->input('ids', []))
            ->where('status', 'pending')
            ->get();

        $checklist = json_encode(array_keys(self::CHECKLIST));
        $count = 0;

        foreach ($leaves as $leave) {
            $oldValues = $leave->toArray();

            $leave->update([
                'status' => 'approved',
                'approved_by' => $leave->approved_by ?? auth()->id(),
                'approved_at' => $leave->approved_at ?? now(),
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'verification_checklist' => $checklist,
            ]);

            \App\Models\AuditLog::log('leave_approved', 'Leave', $leave->id, $oldValues, $leave->toArray());
            $count++;
        }

        return back()->with('success', __('ui.leave_bulk_approved_success', ['count' => $count]));
    }

    public function reject(Request $request, Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', __('ui.leave_already_processed'));
        }

        $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $oldValues = $leave->toArray();

        $leave->update([
            'status' => 'rejected',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'notes' => $request->notes,
        ]);

        \App\Models\AuditLog::log('leave_rejected', 'Leave', $leave->id, $oldValues, $leave->toArray());

        return redirect()
            ->route('verifikasi.leaves.index')
            ->with('success', __('ui.leave_rejected_success'));
    }
}
