<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $leaveTypeId = $request->integer('leave_type_id') ?: null;
        $perPage = in_array($request->integer('per_page'), [5, 10, 15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 10;

        $leaves = Leave::with('user.department', 'approver')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('employee_id', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($leaveTypeId, fn ($query) => $query->where('leave_type_id', $leaveTypeId))
            ->orderBy('start_date', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.leaves.index', [
            'leaves' => $leaves,
            'search' => $search,
            'status' => $status,
            'leaveTypeId' => $leaveTypeId,
            'perPage' => $perPage,
            'leaveTypes' => LeaveType::orderBy('name')->get(),
        ]);
    }

    public function show(Leave $leave)
    {
        $leave->load('user', 'approver');

        return view('admin.leaves.show', compact('leave'));
    }

    public function edit(Leave $leave)
    {
        $leave->load('user', 'approver');

        return view('admin.leaves.edit', compact('leave'));
    }

    public function update(Request $request, Leave $leave)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['required', 'integer', 'min:1', 'max:366'],
        ]);

        $oldValues = $leave->toArray();

        $leave->update([
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'days' => (int) $data['days'],
        ]);

        \App\Models\AuditLog::log('leave_updated', 'Leave', $leave->id, $oldValues, $leave->fresh()->toArray());

        return redirect()
            ->route('admin.leaves.show', $leave)
            ->with('success', __('ui.leave_period_updated'));
    }

    public function approve(Request $request, Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', __('ui.leave_already_processed'));
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $oldValues = $leave->toArray();

        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->notes,
        ]);

        \App\Models\AuditLog::log('leave_approved', 'Leave', $leave->id, $oldValues, $leave->toArray());

        return redirect()
            ->route('admin.leaves.index')
            ->with('success', __('ui.leave_approved_success'));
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

        $count = 0;

        foreach ($leaves as $leave) {
            $oldValues = $leave->toArray();

            $leave->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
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
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->notes,
        ]);

        \App\Models\AuditLog::log('leave_rejected', 'Leave', $leave->id, $oldValues, $leave->toArray());

        return redirect()
            ->route('admin.leaves.index')
            ->with('success', __('ui.leave_rejected_success'));
    }
}
