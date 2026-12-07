<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpCashTransaction;
use App\Models\Erp\ErpExpense;
use App\Models\Erp\ErpFinancePayment;
use App\Models\Erp\ErpInvoice;
use App\Models\Erp\ErpReimbursement;
use App\Models\Erp\ErpTaxRecord;
use Illuminate\Support\Facades\DB;

class FinanceController extends ErpCrudController
{
    protected string $moduleKey = 'finance';

    protected string $modelClass = ErpInvoice::class;

    protected array $statuses = [
        'draft' => 'Draft',
        'waiting_approval' => 'Menunggu Approval',
        'approved' => 'Disetujui',
        'sent' => 'Terkirim',
        'partial' => 'Sebagian',
        'paid' => 'Lunas',
        'overdue' => 'Jatuh Tempo',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
    ];

    protected array $pages = [
        'invoices' => ['kind' => 'invoice', 'title' => 'Invoice', 'singular' => 'Invoice'],
        'receivables' => ['kind' => 'receivable', 'title' => 'Piutang (AR)', 'singular' => 'Piutang'],
        'payments' => ['kind' => 'payment', 'title' => 'Pembayaran Masuk', 'singular' => 'Pembayaran'],
        'cash-bank' => ['kind' => 'cash', 'title' => 'Kas & Bank', 'singular' => 'Transaksi Kas'],
        'expenses' => ['kind' => 'expense', 'title' => 'Pengeluaran', 'singular' => 'Pengeluaran'],
        'reimbursements' => ['kind' => 'reimbursement', 'title' => 'Reimbursement', 'singular' => 'Reimbursement'],
        'tax' => ['kind' => 'tax', 'title' => 'Pajak & Retensi', 'singular' => 'Pajak'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Keuangan', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'payments' => ErpFinancePayment::class,
            'cash-bank' => ErpCashTransaction::class,
            'expenses' => ErpExpense::class,
            'reimbursements' => ErpReimbursement::class,
            'tax' => ErpTaxRecord::class,
            default => ErpInvoice::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpInvoice::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return 'title';
    }


    protected function findRecord(string $page, int $id): \Illuminate\Database\Eloquent\Model
    {
        if ($page === 'receivables') {
            return ErpInvoice::query()->findOrFail($id);
        }

        return parent::findRecord($page, $id);
    }

    protected function queryFor(string $page)
    {
        if ($page === 'receivables') {
            return ErpInvoice::query()->whereNotIn('status', ['paid', 'cancelled']);
        }

        return parent::queryFor($page);
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'invoices' => $this->withStatus([
                'title' => ['label' => 'Judul Invoice', 'type' => 'text', 'required' => true, 'table' => true],
                'invoice_number' => ['label' => 'No. Invoice', 'type' => 'text', 'table' => true],
                'client_name' => ['label' => 'Klien / Instansi', 'type' => 'text', 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'invoice_date' => ['label' => 'Tanggal Invoice', 'type' => 'date', 'table' => true],
                'due_date' => ['label' => 'Jatuh Tempo', 'type' => 'date', 'table' => true],
                'subtotal' => ['label' => 'Subtotal', 'type' => 'currency'],
                'tax' => ['label' => 'Pajak', 'type' => 'currency'],
                'retention' => ['label' => 'Retensi', 'type' => 'currency'],
                'total' => ['label' => 'Total', 'type' => 'currency', 'table' => true],
                'paid_amount' => ['label' => 'Sudah Dibayar', 'type' => 'currency', 'table' => true],
            ]),

            'receivables' => $this->withStatus([
                'title' => ['label' => 'Judul Invoice', 'type' => 'text', 'required' => true, 'table' => true],
                'invoice_number' => ['label' => 'No. Invoice', 'type' => 'text', 'table' => true],
                'client_name' => ['label' => 'Klien / Instansi', 'type' => 'text', 'table' => true],
                'due_date' => ['label' => 'Jatuh Tempo', 'type' => 'date', 'table' => true],
                'total' => ['label' => 'Total', 'type' => 'currency', 'table' => true],
                'paid_amount' => ['label' => 'Sudah Dibayar', 'type' => 'currency', 'table' => true],
            ]),

            'payments' => $this->withStatus([
                'title' => ['label' => 'Judul Pembayaran', 'type' => 'text', 'required' => true, 'table' => true],
                'invoice_ref' => ['label' => 'Ref. Invoice', 'type' => 'text', 'table' => true],
                'payment_date' => ['label' => 'Tanggal Bayar', 'type' => 'date', 'table' => true],
                'amount' => ['label' => 'Jumlah', 'type' => 'currency', 'table' => true],
                'method' => ['label' => 'Metode', 'type' => 'select', 'table' => true, 'options' => [
                    'transfer' => 'Transfer', 'cash' => 'Tunai', 'cheque' => 'Cek', 'other' => 'Lainnya',
                ]],
                'reference_number' => ['label' => 'No. Referensi', 'type' => 'text', 'table' => true],
            ]),

            'cash-bank' => $this->withStatus([
                'title' => ['label' => 'Judul Transaksi', 'type' => 'text', 'required' => true, 'table' => true],
                'transaction_date' => ['label' => 'Tanggal', 'type' => 'date', 'table' => true],
                'type' => ['label' => 'Jenis', 'type' => 'select', 'table' => true, 'options' => [
                    'in' => 'Masuk', 'out' => 'Keluar', 'transfer' => 'Transfer',
                ]],
                'amount' => ['label' => 'Jumlah', 'type' => 'currency', 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'table' => true],
                'bank_account' => ['label' => 'Rekening', 'type' => 'text', 'table' => true],
                'reference_number' => ['label' => 'No. Referensi', 'type' => 'text'],
            ]),

            'expenses' => $this->withStatus([
                'title' => ['label' => 'Judul Pengeluaran', 'type' => 'text', 'required' => true, 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'table' => true],
                'expense_date' => ['label' => 'Tanggal', 'type' => 'date', 'table' => true],
                'amount' => ['label' => 'Jumlah', 'type' => 'currency', 'table' => true],
                'payee' => ['label' => 'Penerima', 'type' => 'text', 'table' => true],
            ]),

            'reimbursements' => $this->withStatus([
                'title' => ['label' => 'Judul Klaim', 'type' => 'text', 'required' => true, 'table' => true],
                'employee_name' => ['label' => 'Karyawan', 'type' => 'text', 'table' => true],
                'expense_date' => ['label' => 'Tanggal Klaim', 'type' => 'date', 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'table' => true],
                'amount' => ['label' => 'Jumlah', 'type' => 'currency', 'table' => true],
            ]),

            'tax' => $this->withStatus([
                'title' => ['label' => 'Judul Pajak', 'type' => 'text', 'required' => true, 'table' => true],
                'invoice_ref' => ['label' => 'Ref. Invoice', 'type' => 'text', 'table' => true],
                'tax_type' => ['label' => 'Jenis Pajak', 'type' => 'select', 'table' => true, 'options' => [
                    'ppn' => 'PPN', 'pph21' => 'PPh 21', 'pph23' => 'PPh 23', 'pph4' => 'PPh 4',
                ]],
                'taxable_amount' => ['label' => 'Dasar Pajak', 'type' => 'currency', 'table' => true],
                'tax_amount' => ['label' => 'Nilai Pajak', 'type' => 'currency', 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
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
            'invoices' => ErpInvoice::count(),
            'receivables' => ErpInvoice::whereNotIn('status', ['paid', 'cancelled'])->count(),
            'payments' => ErpFinancePayment::count(),
            'cash-bank' => ErpCashTransaction::count(),
            'expenses' => ErpExpense::count(),
            'reimbursements' => ErpReimbursement::count(),
            'tax' => ErpTaxRecord::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpInvoice::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        $outstanding = ErpInvoice::whereNotIn('status', ['paid', 'cancelled'])
            ->selectRaw('COALESCE(SUM(total - COALESCE(paid_amount,0)),0) as total')->value('total');

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpInvoice::count(),
            'recent' => ErpInvoice::latest('id')->limit(6)->get(),
            'titleColumn' => 'title',
            'kpis' => [
                ['label' => 'Total Invoice', 'value' => 'Rp '.number_format((float) ErpInvoice::sum('total'), 0, ',', '.')],
                ['label' => 'Piutang', 'value' => 'Rp '.number_format((float) $outstanding, 0, ',', '.')],
                ['label' => 'Sudah Dibayar', 'value' => 'Rp '.number_format((float) ErpInvoice::sum('paid_amount'), 0, ',', '.')],
                ['label' => 'Pengeluaran', 'value' => 'Rp '.number_format((float) ErpExpense::sum('amount'), 0, ',', '.')],
            ],
        ]);
    }
}
