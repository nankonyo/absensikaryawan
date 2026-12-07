<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpGoodsReceipt;
use App\Models\Erp\ErpPurchaseOrder;
use App\Models\Erp\ErpPurchaseRequest;
use App\Models\Erp\ErpRfq;
use App\Models\Erp\ErpVendor;
use App\Models\Erp\ErpVendorEvaluation;
use App\Models\Erp\ErpVendorInvoice;
use Illuminate\Support\Facades\DB;

class ProcurementController extends ErpCrudController
{
    protected string $moduleKey = 'procurement';

    protected string $modelClass = ErpPurchaseOrder::class;

    protected array $statuses = [
        'draft' => 'Draft',
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'ordered' => 'Dipesan',
        'received' => 'Diterima',
        'paid' => 'Dibayar',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
    ];

    protected array $pages = [
        'requests' => ['kind' => 'request', 'title' => 'Permintaan Pembelian', 'singular' => 'Permintaan Pembelian'],
        'rfq' => ['kind' => 'rfq', 'title' => 'RFQ & Perbandingan', 'singular' => 'RFQ'],
        'purchase-orders' => ['kind' => 'po', 'title' => 'Purchase Order', 'singular' => 'Purchase Order'],
        'receipts' => ['kind' => 'receipt', 'title' => 'Penerimaan Barang', 'singular' => 'Penerimaan'],
        'invoices' => ['kind' => 'invoice', 'title' => 'Tagihan Vendor', 'singular' => 'Tagihan Vendor'],
        'vendors' => ['kind' => 'vendor', 'title' => 'Master Vendor', 'singular' => 'Vendor'],
        'vendor-evaluations' => ['kind' => 'evaluation', 'title' => 'Evaluasi Vendor', 'singular' => 'Evaluasi Vendor'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Pengadaan', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'requests' => ErpPurchaseRequest::class,
            'rfq' => ErpRfq::class,
            'receipts' => ErpGoodsReceipt::class,
            'invoices' => ErpVendorInvoice::class,
            'vendors' => ErpVendor::class,
            'vendor-evaluations' => ErpVendorEvaluation::class,
            default => ErpPurchaseOrder::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpPurchaseOrder::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return $page === 'vendors' ? 'name' : 'title';
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'requests' => $this->withStatus([
                'title' => ['label' => 'Judul Permintaan', 'type' => 'text', 'required' => true, 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'requested_by' => ['label' => 'Pemohon', 'type' => 'text', 'table' => true],
                'needed_at' => ['label' => 'Dibutuhkan Pada', 'type' => 'date', 'table' => true],
                'total_estimate' => ['label' => 'Estimasi Nilai', 'type' => 'currency', 'table' => true],
                'purpose' => ['label' => 'Tujuan / Alasan', 'type' => 'textarea', 'rows' => 3],
            ]),

            'rfq' => $this->withStatus([
                'title' => ['label' => 'Judul RFQ', 'type' => 'text', 'required' => true, 'table' => true],
                'purchase_request_ref' => ['label' => 'Ref. Permintaan', 'type' => 'text', 'table' => true],
                'vendor_count' => ['label' => 'Jumlah Vendor', 'type' => 'number', 'table' => true],
                'due_date' => ['label' => 'Batas Penawaran', 'type' => 'date', 'table' => true],
            ]),

            'purchase-orders' => $this->withStatus([
                'title' => ['label' => 'Judul PO', 'type' => 'text', 'required' => true, 'table' => true],
                'vendor_name' => ['label' => 'Vendor', 'type' => 'text', 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'item_description' => ['label' => 'Deskripsi Barang/Jasa', 'type' => 'text', 'table' => true],
                'quantity' => ['label' => 'Jumlah', 'type' => 'number', 'table' => true],
                'unit' => ['label' => 'Satuan', 'type' => 'text'],
                'unit_price' => ['label' => 'Harga Satuan', 'type' => 'currency'],
                'total_amount' => ['label' => 'Total', 'type' => 'currency', 'table' => true],
                'order_date' => ['label' => 'Tanggal Order', 'type' => 'date', 'table' => true],
                'expected_date' => ['label' => 'Estimasi Tiba', 'type' => 'date', 'table' => true],
            ]),

            'receipts' => $this->withStatus([
                'title' => ['label' => 'Judul Penerimaan', 'type' => 'text', 'required' => true, 'table' => true],
                'purchase_order_ref' => ['label' => 'Ref. PO', 'type' => 'text', 'table' => true],
                'received_date' => ['label' => 'Tanggal Terima', 'type' => 'date', 'table' => true],
                'received_by' => ['label' => 'Diterima Oleh', 'type' => 'text', 'table' => true],
                'location' => ['label' => 'Lokasi', 'type' => 'text', 'table' => true],
                'condition' => ['label' => 'Kondisi', 'type' => 'select', 'table' => true, 'options' => [
                    'good' => 'Baik', 'minor_damage' => 'Rusak Ringan', 'major_damage' => 'Rusak Berat',
                ]],
            ]),

            'invoices' => $this->withStatus([
                'title' => ['label' => 'Judul Tagihan', 'type' => 'text', 'required' => true, 'table' => true],
                'vendor_name' => ['label' => 'Vendor', 'type' => 'text', 'table' => true],
                'invoice_number' => ['label' => 'No. Invoice', 'type' => 'text', 'table' => true],
                'invoice_date' => ['label' => 'Tanggal Invoice', 'type' => 'date', 'table' => true],
                'due_date' => ['label' => 'Jatuh Tempo', 'type' => 'date', 'table' => true],
                'total_amount' => ['label' => 'Total', 'type' => 'currency', 'table' => true],
            ]),

            'vendors' => $this->withStatus([
                'name' => ['label' => 'Nama Vendor', 'type' => 'text', 'required' => true, 'table' => true],
                'contact_person' => ['label' => 'Kontak Person', 'type' => 'text', 'table' => true],
                'phone' => ['label' => 'Telepon', 'type' => 'tel', 'table' => true],
                'email' => ['label' => 'Email', 'type' => 'email', 'table' => true],
                'npwp' => ['label' => 'NPWP', 'type' => 'text'],
                'address' => ['label' => 'Alamat', 'type' => 'textarea', 'rows' => 3],
            ]),

            'vendor-evaluations' => $this->withStatus([
                'title' => ['label' => 'Judul Evaluasi', 'type' => 'text', 'required' => true, 'table' => true],
                'vendor_name' => ['label' => 'Vendor', 'type' => 'text', 'table' => true],
                'evaluation_date' => ['label' => 'Tanggal Evaluasi', 'type' => 'date', 'table' => true],
                'quality_score' => ['label' => 'Skor Kualitas', 'type' => 'number', 'table' => true],
                'delivery_score' => ['label' => 'Skor Pengiriman', 'type' => 'number', 'table' => true],
                'price_score' => ['label' => 'Skor Harga', 'type' => 'number', 'table' => true],
                'average_score' => ['label' => 'Rata-rata', 'type' => 'number', 'table' => true],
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
            'requests' => ErpPurchaseRequest::count(),
            'rfq' => ErpRfq::count(),
            'purchase-orders' => ErpPurchaseOrder::count(),
            'receipts' => ErpGoodsReceipt::count(),
            'invoices' => ErpVendorInvoice::count(),
            'vendors' => ErpVendor::count(),
            'vendor-evaluations' => ErpVendorEvaluation::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpPurchaseOrder::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => array_sum($pageCounts),
            'recent' => ErpPurchaseOrder::latest('id')->limit(6)->get(),
            'titleColumn' => 'title',
            'kpis' => [
                ['label' => 'Nilai PO', 'value' => 'Rp '.number_format((float) ErpPurchaseOrder::sum('total_amount'), 0, ',', '.')],
                ['label' => 'PO Aktif', 'value' => number_format(ErpPurchaseOrder::whereIn('status', ['approved', 'ordered'])->count())],
                ['label' => 'Vendor Aktif', 'value' => number_format(ErpVendor::where('status', 'active')->count())],
                ['label' => 'Tagihan Vendor', 'value' => number_format(ErpVendorInvoice::count())],
            ],
        ]);
    }
}
