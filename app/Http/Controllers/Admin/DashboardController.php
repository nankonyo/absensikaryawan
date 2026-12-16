<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\User;
use App\Support\Module;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Dashboard semua modul (overview lintas modul).
     */
    public function index()
    {
        $today = Carbon::today();
        $moduleDefs = Module::all();

        $statsByModule = [
            'hrm' => [
                ['label' => __('ui.total_employees'), 'value' => $this->employeeCount()],
                ['label' => __('ui.todays_attendance'), 'value' => Schema::hasTable('attendances')
                    ? Attendance::whereDate('date', $today)->count()
                    : 0],
                ['label' => __('ui.pending_approvals'), 'value' => Schema::hasTable('leaves')
                    ? Leave::where('status', 'pending')->count()
                    : 0],
            ],
            'project-management' => [
                ['label' => 'Project', 'value' => $this->countTable('internal_projects')],
                ['label' => 'Task', 'value' => $this->countTable('internal_tasks')],
                ['label' => 'Aktivitas Bulan Ini', 'value' => $this->countTable('internal_activity_logs', fn ($q) => $q->where('activity_date', '>=', $today->copy()->startOfMonth()->toDateString()))],
            ],
            'general-setting' => [
                ['label' => 'Pengguna', 'value' => $this->countTable('users')],
                ['label' => 'Departemen', 'value' => $this->countTable('departments')],
                ['label' => 'Jabatan', 'value' => $this->countTable('positions')],
                ['label' => 'Cabang', 'value' => $this->countTable('branches')],
            ],
            'asset' => [
                ['label' => 'Aset', 'value' => $this->countTable('erp_assets')],
                ['label' => 'Kategori', 'value' => $this->countTable('erp_asset_categories')],
                ['label' => 'Mutasi', 'value' => $this->countTable('erp_asset_mutations')],
            ],
            'logistics' => [
                ['label' => 'Surat Jalan', 'value' => $this->countTable('erp_delivery_orders')],
                ['label' => 'Permintaan Kirim', 'value' => $this->countTable('erp_delivery_requests')],
                ['label' => 'BAST', 'value' => $this->countTable('erp_bast_documents')],
            ],
            'correspondence' => [
                ['label' => 'Surat', 'value' => $this->countTable('erp_letters')],
                ['label' => 'Surat Keluar', 'value' => $this->countTable('erp_outgoing_letters')],
                ['label' => 'Surat Masuk', 'value' => $this->countTable('erp_incoming_letters')],
            ],
            'procurement' => [
                ['label' => 'Permintaan Pembelian', 'value' => $this->countTable('erp_purchase_requests')],
                ['label' => 'Purchase Order', 'value' => $this->countTable('erp_purchase_orders')],
                ['label' => 'Vendor', 'value' => $this->countTable('erp_vendors')],
            ],
            'finance' => [
                ['label' => 'Invoice', 'value' => $this->countTable('erp_invoices')],
                ['label' => 'Pembayaran', 'value' => $this->countTable('erp_finance_payments')],
                ['label' => 'Pengeluaran', 'value' => $this->countTable('erp_expenses')],
            ],
            'crm' => [
                ['label' => 'Klien', 'value' => $this->countTable('erp_clients')],
                ['label' => 'Lead', 'value' => $this->countTable('erp_crm_leads')],
                ['label' => 'Opportunity', 'value' => $this->countTable('erp_crm_opportunities')],
            ],
            'contract' => [
                ['label' => 'Kontrak', 'value' => $this->countTable('erp_contracts')],
                ['label' => 'Addendum', 'value' => $this->countTable('erp_contract_addendums')],
                ['label' => 'Milestone', 'value' => $this->countTable('erp_contract_milestones')],
            ],
            'helpdesk' => [
                ['label' => 'Tiket', 'value' => $this->countTable('erp_tickets')],
                ['label' => 'Kunjungan', 'value' => $this->countTable('erp_ticket_visits')],
                ['label' => 'Knowledge Base', 'value' => $this->countTable('erp_kb_articles')],
            ],
            'payroll' => [
                ['label' => 'Periode Payroll', 'value' => $this->countTable('erp_payroll_periods')],
                ['label' => 'Data Gaji', 'value' => $this->countTable('erp_payroll_salaries')],
                ['label' => 'Slip Gaji', 'value' => $this->countTable('erp_payslips')],
            ],
            'resource' => [
                ['label' => 'Timesheet', 'value' => $this->countTable('erp_timesheets')],
                ['label' => 'Alokasi', 'value' => $this->countTable('erp_resource_allocations')],
                ['label' => 'Kapasitas', 'value' => $this->countTable('erp_resource_capacities')],
            ],
            'approval' => [
                ['label' => 'Permintaan Approval', 'value' => $this->countTable('erp_approval_requests')],
                ['label' => 'Workflow', 'value' => $this->countTable('erp_approval_workflows')],
                ['label' => 'Delegasi', 'value' => $this->countTable('erp_approval_delegations')],
            ],
            'analytics' => [
                ['label' => 'Domain Laporan', 'value' => 7],
                ['label' => 'Total Data ERP', 'value' => $this->erpDataTotal()],
            ],
            'guide' => [
                ['label' => 'Dokumentasi', 'value' => $this->countTable('internal_dokumentasi')],
                ['label' => 'Video Tutorial', 'value' => $this->countTable('internal_video_tutorials')],
                ['label' => 'Pengumuman', 'value' => $this->countTable('internal_announcements')],
            ],
        ];

        $modules = [];

        foreach ($moduleDefs as $key => $module) {
            if (! ($module['available'] ?? false)) {
                continue;
            }

            $modules[] = [
                'key' => $key,
                'label' => $module['label'] ?? $key,
                'description' => $module['description'] ?? '',
                'color' => $module['color'] ?? '#334155',
                'icon' => $module['icon'] ?? [],
                'url' => Module::url($key),
                'stats' => $statsByModule[$key] ?? [],
            ];
        }

        return view('admin.dashboard', [
            'modules' => $modules,
            'totalModules' => count($modules),
            'totalErpData' => $this->erpDataTotal(),
        ]);
    }

    /**
     * Dashboard HRM admin (dipindah ke /hrm/admin/dashboard).
     */
    public function hrm()
    {
        $today = Carbon::today();

        // Total employees = every user except the system administrator.
        $employeeQuery = User::whereHas('role', fn ($q) => $q->where('name', '!=', 'admin'));
        $totalKaryawan = (clone $employeeQuery)->count();
        $permanentEmployees = (clone $employeeQuery)->where('employment_status', 'permanent')->count();
        $contractEmployees = (clone $employeeQuery)->where('employment_status', 'contract')->count();

        // Today's attendance
        $todayAttendances = Attendance::whereDate('date', $today)->count();
        $todayLate = Attendance::whereDate('date', $today)
            ->where('late_duration', '>', 0)
            ->count();

        // Pending approvals
        $pendingLeaves = Leave::where('status', 'pending')->count();

        // This month stats
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $monthlyAttendance = Attendance::whereBetween('date', [$monthStart, $monthEnd])
            ->whereNotNull('check_in')
            ->count();

        // Recent attendances
        $recentAttendances = Attendance::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Charts data - Last 7 days attendance
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = [
                'date' => $date->format('d/m/Y'),
                'count' => Attendance::whereDate('date', $date)->whereNotNull('check_in')->count(),
                'late' => Attendance::whereDate('date', $date)->where('late_duration', '>', 0)->count(),
            ];
        }

        return view('admin.hrm-dashboard', compact(
            'totalKaryawan',
            'permanentEmployees',
            'contractEmployees',
            'todayAttendances',
            'todayLate',
            'pendingLeaves',
            'monthlyAttendance',
            'recentAttendances',
            'last7Days'
        ));
    }

    protected function employeeCount(): int
    {
        if (! Schema::hasTable('users')) {
            return 0;
        }

        return User::whereHas('role', fn ($q) => $q->where('name', '!=', 'admin'))->count();
    }

    protected function countTable(string $table, ?\Closure $constraint = null): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        if ($constraint) {
            $constraint($query);
        }

        return (int) $query->count();
    }

    protected function erpDataTotal(): int
    {
        $tables = [
            'erp_assets', 'erp_delivery_orders', 'erp_letters', 'erp_purchase_orders',
            'erp_invoices', 'erp_clients', 'erp_contracts', 'erp_tickets',
            'erp_payroll_periods', 'erp_timesheets', 'erp_approval_requests',
        ];

        return array_sum(array_map(fn (string $table) => $this->countTable($table), $tables));
    }
}
