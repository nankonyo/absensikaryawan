<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpResourceAllocation;
use App\Models\Erp\ErpResourceCapacity;
use App\Models\Erp\ErpResourceUtilization;
use App\Models\Erp\ErpTimesheet;
use App\Models\Erp\ErpTimesheetApproval;
use Illuminate\Support\Facades\DB;

class ResourceController extends ErpCrudController
{
    protected string $moduleKey = 'resource';

    protected string $modelClass = ErpTimesheet::class;

    protected array $statuses = [
        'draft' => 'Draft',
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'planned' => 'Direncanakan',
        'active' => 'Aktif',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected array $pages = [
        'timesheets' => ['kind' => 'timesheet', 'title' => 'Timesheet Saya', 'singular' => 'Timesheet'],
        'approvals' => ['kind' => 'approval', 'title' => 'Approval Timesheet', 'singular' => 'Approval Timesheet'],
        'allocations' => ['kind' => 'allocation', 'title' => 'Alokasi Resource', 'singular' => 'Alokasi'],
        'capacity' => ['kind' => 'capacity', 'title' => 'Kapasitas Tim', 'singular' => 'Kapasitas'],
        'utilization' => ['kind' => 'utilization', 'title' => 'Utilisasi', 'singular' => 'Utilisasi'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Resource', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'approvals' => ErpTimesheetApproval::class,
            'allocations' => ErpResourceAllocation::class,
            'capacity' => ErpResourceCapacity::class,
            'utilization' => ErpResourceUtilization::class,
            default => ErpTimesheet::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpTimesheet::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return 'title';
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'timesheets' => $this->withStatus([
                'title' => ['label' => 'Aktivitas', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan / Konsultan', 'type' => 'text', 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'role' => ['label' => 'Role di Proyek', 'type' => 'text', 'table' => true],
                'entry_date' => ['label' => 'Tanggal Entry', 'type' => 'date', 'table' => true],
                'hours' => ['label' => 'Jam', 'type' => 'number', 'table' => true],
                'billable' => ['label' => 'Billable', 'type' => 'checkbox', 'table' => true],
            ]),

            'approvals' => $this->withStatus([
                'title' => ['label' => 'Judul Approval', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'total_hours' => ['label' => 'Total Jam', 'type' => 'number', 'table' => true],
            ]),

            'allocations' => $this->withStatus([
                'title' => ['label' => 'Judul Alokasi', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'role' => ['label' => 'Role', 'type' => 'text', 'table' => true],
                'allocation_percent' => ['label' => 'Alokasi (%)', 'type' => 'number', 'table' => true],
                'start_date' => ['label' => 'Mulai', 'type' => 'date', 'table' => true],
                'end_date' => ['label' => 'Selesai', 'type' => 'date', 'table' => true],
            ]),

            'capacity' => $this->withStatus([
                'title' => ['label' => 'Judul Kapasitas', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'available_hours' => ['label' => 'Jam Tersedia', 'type' => 'number', 'table' => true],
                'allocated_hours' => ['label' => 'Jam Terpakai', 'type' => 'number', 'table' => true],
            ]),

            'utilization' => $this->withStatus([
                'title' => ['label' => 'Judul Utilisasi', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'billable_hours' => ['label' => 'Jam Billable', 'type' => 'number', 'table' => true],
                'non_billable_hours' => ['label' => 'Jam Non-Billable', 'type' => 'number', 'table' => true],
                'utilization_percent' => ['label' => 'Utilisasi (%)', 'type' => 'number', 'table' => true],
            ]),

            default => parent::fieldsFor($page),
        };
    }

    protected function withStatus(array $fields): array
    {
        $fields['status'] = ['label' => 'Status', 'type' => 'select', 'options' => $this->statuses, 'table' => true, 'required' => true];
        $fields['notes'] = ['label' => 'Catatan', 'type' => 'textarea', 'rows' => 3];

        return $fields;
    }

    public function dashboard()
    {
        $pageCounts = [
            'timesheets' => ErpTimesheet::count(),
            'approvals' => ErpTimesheetApproval::count(),
            'allocations' => ErpResourceAllocation::count(),
            'capacity' => ErpResourceCapacity::count(),
            'utilization' => ErpResourceUtilization::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpTimesheet::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpTimesheet::count(),
            'recent' => ErpTimesheet::latest('id')->limit(6)->get(),
            'titleColumn' => 'title',
            'kpis' => [
                ['label' => 'Total Jam', 'value' => number_format((float) ErpTimesheet::sum('hours'), 1, ',', '.')],
                ['label' => 'Jam Billable', 'value' => number_format((float) ErpTimesheet::where('billable', true)->sum('hours'), 1, ',', '.')],
                ['label' => 'Alokasi Aktif', 'value' => number_format(ErpResourceAllocation::where('status', 'active')->count())],
                ['label' => 'Rata-rata Utilisasi', 'value' => number_format((float) ErpResourceUtilization::avg('utilization_percent'), 1, ',', '.').'%'],
            ],
        ]);
    }
}
