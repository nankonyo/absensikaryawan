<?php

namespace App\Http\Controllers\InternalApp;

use App\Models\AttendanceReason;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Erp\ErpAsset;
use App\Models\Erp\ErpContract;
use App\Models\Erp\ErpCrmRecord;
use App\Models\Erp\ErpVendor;
use App\Models\LeaveType;
use App\Models\OfficeLocation;
use App\Models\Position;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class AjaxController extends Controller
{
    public function options(Request $request)
    {
        $type = (string) $request->input('type', '');
        $q = trim((string) $request->input('q', ''));
        $like = '%'.mb_strtolower($q).'%';

        $results = match ($type) {
            'users' => User::query()
                ->where('is_active', true)
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($like) {
                    $w->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(employee_id, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
                }))
                ->orderBy('name')->limit(50)->get()
                ->map(fn (User $user) => [
                    'id' => (int) $user->id,
                    'text' => $user->employee_id ? $user->name.' — '.$user->employee_id : $user->name,
                ])->all(),

            'projects' => DB::table('internal_projects')
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->limit(50)->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'roles' => Role::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get()
                ->map(fn (Role $role) => ['id' => (int) $role->id, 'text' => $role->display_name ?: $role->name])->all(),

            'departments' => Department::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'units' => Unit::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'positions' => Position::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'branches' => Branch::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'leave_types' => LeaveType::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'attendance_reasons' => AttendanceReason::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'office_locations' => OfficeLocation::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'assets' => ErpAsset::query()
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($like) {
                    $w->whereRaw('LOWER(name) LIKE ?', [$like])->orWhereRaw('LOWER(code) LIKE ?', [$like]);
                }))
                ->orderBy('name')->limit(50)->get(['id', 'name', 'code'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name.' — '.$row->code])->all(),

            'clients' => ErpCrmRecord::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->limit(50)->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'vendors' => ErpVendor::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$like]))
                ->orderBy('name')->limit(50)->get(['id', 'name'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->name])->all(),

            'contracts' => ErpContract::query()
                ->when($q !== '', fn ($query) => $query->whereRaw('LOWER(title) LIKE ?', [$like]))
                ->orderBy('title')->limit(50)->get(['id', 'title'])
                ->map(fn ($row) => ['id' => (int) $row->id, 'text' => $row->title])->all(),

            default => [],
        };

        return response()->json(['results' => $results]);
    }
}
