<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpBastDocument;
use App\Models\Erp\ErpCourier;
use App\Models\Erp\ErpDeliveryOrder;
use App\Models\Erp\ErpDeliveryRequest;
use App\Models\Erp\ErpDeliveryReturn;
use App\Models\Erp\ErpShipmentTracking;
use Illuminate\Support\Facades\DB;

class LogisticsController extends ErpCrudController
{
    protected string $moduleKey = 'logistics';

    protected string $modelClass = ErpDeliveryOrder::class;

    protected string $titleColumn = 'item_description';

    protected array $statuses = [
        'draft' => 'Draft',
        'requested' => 'Diminta',
        'approved' => 'Disetujui',
        'shipped' => 'Dikirim',
        'in_transit' => 'Dalam Perjalanan',
        'received' => 'Diterima',
        'completed' => 'Selesai',
        'returned' => 'Retur',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
    ];

    protected array $pages = [
        'requests' => ['kind' => 'request', 'title' => 'Permintaan Pengiriman', 'singular' => 'Permintaan Pengiriman'],
        'delivery-orders' => ['kind' => 'delivery_order', 'title' => 'Surat Jalan', 'singular' => 'Surat Jalan'],
        'bast' => ['kind' => 'bast', 'title' => 'BAST', 'singular' => 'BAST'],
        'returns' => ['kind' => 'return', 'title' => 'Retur Pengiriman', 'singular' => 'Retur'],
        'tracking' => ['kind' => 'tracking', 'title' => 'Tracking Pengiriman', 'singular' => 'Tracking'],
        'master' => ['kind' => 'courier', 'title' => 'Master Kurir', 'singular' => 'Kurir'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Logistik', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'requests' => ErpDeliveryRequest::class,
            'bast' => ErpBastDocument::class,
            'returns' => ErpDeliveryReturn::class,
            'tracking' => ErpShipmentTracking::class,
            'master' => ErpCourier::class,
            default => ErpDeliveryOrder::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpDeliveryOrder::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return match ($page) {
            'delivery-orders', 'reports' => 'item_description',
            'master' => 'name',
            default => 'title',
        };
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'requests' => $this->withStatus([
                'title' => ['label' => 'Judul Permintaan', 'type' => 'text', 'required' => true, 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'destination' => ['label' => 'Tujuan / Daerah', 'type' => 'text', 'table' => true],
                'requested_by' => ['label' => 'Pemohon', 'type' => 'text', 'table' => true],
                'needed_at' => ['label' => 'Dibutuhkan Pada', 'type' => 'date', 'table' => true],
                'purpose' => ['label' => 'Tujuan Pengiriman', 'type' => 'textarea', 'rows' => 3],
            ]),

            'delivery-orders' => $this->withStatus([
                'item_description' => ['label' => 'Barang / Deskripsi', 'type' => 'text', 'required' => true, 'table' => true],
                'destination' => ['label' => 'Tujuan / Daerah', 'type' => 'text', 'table' => true],
                'recipient_name' => ['label' => 'Penerima', 'type' => 'text', 'table' => true],
                'recipient_phone' => ['label' => 'Telepon Penerima', 'type' => 'tel'],
                'courier' => ['label' => 'Kurir / Ekspedisi', 'type' => 'text', 'table' => true],
                'tracking_number' => ['label' => 'No. Resi', 'type' => 'text', 'table' => true],
                'ship_date' => ['label' => 'Tanggal Kirim', 'type' => 'date', 'table' => true],
                'estimated_arrival' => ['label' => 'Estimasi Tiba', 'type' => 'date'],
                'quantity' => ['label' => 'Jumlah', 'type' => 'number', 'table' => true],
            ]),

            'bast' => $this->withStatus([
                'title' => ['label' => 'Judul BAST', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien / Instansi', 'type' => 'text', 'table' => true],
                'delivery_order_ref' => ['label' => 'Ref. Surat Jalan', 'type' => 'text', 'table' => true],
                'received_by' => ['label' => 'Diterima Oleh', 'type' => 'text', 'table' => true],
                'received_position' => ['label' => 'Jabatan Penerima', 'type' => 'text'],
                'received_at' => ['label' => 'Tanggal Terima', 'type' => 'date', 'table' => true],
                'condition_notes' => ['label' => 'Catatan Kondisi', 'type' => 'textarea', 'rows' => 3],
            ]),

            'returns' => $this->withStatus([
                'title' => ['label' => 'Judul Retur', 'type' => 'text', 'required' => true, 'table' => true],
                'delivery_order_ref' => ['label' => 'Ref. Surat Jalan', 'type' => 'text', 'table' => true],
                'return_date' => ['label' => 'Tanggal Retur', 'type' => 'date', 'table' => true],
                'received_at' => ['label' => 'Tanggal Diterima Kembali', 'type' => 'date', 'table' => true],
                'reason' => ['label' => 'Alasan Retur', 'type' => 'textarea', 'rows' => 3],
            ]),

            'tracking' => $this->withStatus([
                'title' => ['label' => 'Judul Tracking', 'type' => 'text', 'required' => true, 'table' => true],
                'tracking_number' => ['label' => 'No. Resi', 'type' => 'text', 'table' => true],
                'location' => ['label' => 'Lokasi Terakhir', 'type' => 'text', 'table' => true],
                'occurred_at' => ['label' => 'Waktu Update', 'type' => 'date', 'table' => true],
                'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'rows' => 3],
            ]),

            'master' => $this->withStatus([
                'name' => ['label' => 'Nama Kurir', 'type' => 'text', 'required' => true, 'table' => true],
                'type' => ['label' => 'Tipe', 'type' => 'select', 'table' => true, 'options' => [
                    'expedition' => 'Ekspedisi', 'internal' => 'Internal',
                ]],
                'phone' => ['label' => 'Telepon', 'type' => 'tel', 'table' => true],
                'tracking_url' => ['label' => 'URL Tracking', 'type' => 'url'],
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
            'requests' => ErpDeliveryRequest::count(),
            'delivery-orders' => ErpDeliveryOrder::count(),
            'bast' => ErpBastDocument::count(),
            'returns' => ErpDeliveryReturn::count(),
            'tracking' => ErpShipmentTracking::count(),
            'master' => ErpCourier::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpDeliveryOrder::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpDeliveryOrder::count(),
            'recent' => ErpDeliveryOrder::latest('id')->limit(6)->get(),
            'titleColumn' => 'item_description',
            'kpis' => [
                ['label' => 'Dalam Perjalanan', 'value' => number_format(ErpDeliveryOrder::whereIn('status', ['shipped', 'in_transit'])->count())],
                ['label' => 'Sudah Diterima', 'value' => number_format(ErpDeliveryOrder::whereIn('status', ['received', 'completed'])->count())],
                ['label' => 'Permintaan Pending', 'value' => number_format(ErpDeliveryRequest::whereIn('status', ['draft', 'requested'])->count())],
                ['label' => 'BAST Terbit', 'value' => number_format(ErpBastDocument::count())],
            ],
        ]);
    }
}
