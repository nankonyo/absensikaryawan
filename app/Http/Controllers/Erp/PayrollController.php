<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpExpenseClaim;
use App\Models\Erp\ErpOvertimeRequest;
use App\Models\Erp\ErpPayrollRecord;
use App\Models\Erp\ErpPayrollSalary;
use App\Models\Erp\ErpPayrollTransfer;
use App\Models\Erp\ErpPayslip;
use Illuminate\Support\Facades\DB;

class PayrollController extends ErpCrudController
{
    protected string $moduleKey = 'payroll';

    protected string $modelClass = ErpPayrollRecord::class;

    protected array $statuses = [
        'draft' => 'Draft',
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'paid' => 'Dibayar',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
    ];

    protected array $pages = [
        'periods' => ['kind' => 'period', 'title' => 'Periode Payroll', 'singular' => 'Periode Payroll'],
        'salaries' => ['kind' => 'salary', 'title' => 'Data Gaji', 'singular' => 'Data Gaji'],
        'overtime' => ['kind' => 'overtime', 'title' => 'Lembur & Potongan', 'singular' => 'Lembur'],
        'claims' => ['kind' => 'claim', 'title' => 'Klaim & Reimbursement', 'singular' => 'Klaim'],
        'payslips' => ['kind' => 'payslip', 'title' => 'Slip Gaji', 'singular' => 'Slip Gaji'],
        'transfers' => ['kind' => 'transfer', 'title' => 'Transfer Bank', 'singular' => 'Transfer'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Payroll', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'salaries' => ErpPayrollSalary::class,
            'overtime' => ErpOvertimeRequest::class,
            'claims' => ErpExpenseClaim::class,
            'payslips' => ErpPayslip::class,
            'transfers' => ErpPayrollTransfer::class,
            default => ErpPayrollRecord::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpPayrollRecord::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return 'title';
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'periods' => $this->withStatus([
                'title' => ['label' => 'Judul Periode', 'type' => 'text', 'required' => true, 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
            ]),

            'salaries' => $this->withStatus([
                'title' => ['label' => 'Judul Gaji', 'type' => 'text', 'required' => true, 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'employee_id' => ['label' => 'NIP', 'type' => 'text', 'table' => true],
                'base_salary' => ['label' => 'Gaji Pokok', 'type' => 'currency'],
                'allowances' => ['label' => 'Tunjangan', 'type' => 'currency'],
                'deductions' => ['label' => 'Potongan', 'type' => 'currency', 'table' => true],
                'net_salary' => ['label' => 'Gaji Bersih', 'type' => 'currency', 'table' => true],
            ]),

            'overtime' => $this->withStatus([
                'title' => ['label' => 'Judul Lembur', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'overtime_date' => ['label' => 'Tanggal', 'type' => 'date', 'table' => true],
                'hours' => ['label' => 'Jam', 'type' => 'number', 'table' => true],
                'reason' => ['label' => 'Alasan', 'type' => 'textarea', 'rows' => 3],
            ]),

            'claims' => $this->withStatus([
                'title' => ['label' => 'Judul Klaim', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'claim_date' => ['label' => 'Tanggal Klaim', 'type' => 'date', 'table' => true],
                'claim_type' => ['label' => 'Jenis Klaim', 'type' => 'text', 'table' => true],
                'amount' => ['label' => 'Jumlah', 'type' => 'currency', 'table' => true],
            ]),

            'payslips' => $this->withStatus([
                'title' => ['label' => 'Judul Slip', 'type' => 'text', 'required' => true, 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'net_salary' => ['label' => 'Gaji Bersih', 'type' => 'currency', 'table' => true],
                'generated_at' => ['label' => 'Tanggal Generate', 'type' => 'date', 'table' => true],
            ]),

            'transfers' => $this->withStatus([
                'title' => ['label' => 'Judul Transfer', 'type' => 'text', 'required' => true, 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'bank_account' => ['label' => 'Rekening Bank', 'type' => 'text', 'table' => true],
                'total_amount' => ['label' => 'Total Transfer', 'type' => 'currency', 'table' => true],
                'transfer_date' => ['label' => 'Tanggal Transfer', 'type' => 'date', 'table' => true],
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
            'periods' => ErpPayrollRecord::count(),
            'salaries' => ErpPayrollSalary::count(),
            'overtime' => ErpOvertimeRequest::count(),
            'claims' => ErpExpenseClaim::count(),
            'payslips' => ErpPayslip::count(),
            'transfers' => ErpPayrollTransfer::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpPayrollRecord::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => array_sum($pageCounts),
            'recent' => ErpPayrollRecord::latest('id')->limit(6)->get(),
            'titleColumn' => 'title',
            'kpis' => [
                ['label' => 'Total Gaji Bersih', 'value' => 'Rp '.number_format((float) ErpPayrollSalary::sum('net_salary'), 0, ',', '.')],
                ['label' => 'Total Klaim', 'value' => 'Rp '.number_format((float) ErpExpenseClaim::sum('amount'), 0, ',', '.')],
                ['label' => 'Jam Lembur', 'value' => number_format((float) ErpOvertimeRequest::sum('hours'), 1, ',', '.')],
                ['label' => 'Slip Gaji', 'value' => number_format(ErpPayslip::count())],
            ],
        ]);
    }
}
