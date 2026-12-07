<?php

namespace App\Http\Controllers\Erp;

use App\Models\AuditLog;
use App\Models\Erp\ErpAsset;
use App\Models\Erp\ErpAssetCategory;
use App\Models\Erp\ErpAssetDisposal;
use App\Models\Erp\ErpAssetLocation;
use App\Models\Erp\ErpAssetMaintenance;
use App\Models\Erp\ErpAssetMutation;
use App\Models\Erp\ErpAssetOpname;
use App\Models\Erp\ErpSoftwareLicense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetController extends ErpCrudController
{
    protected string $moduleKey = 'asset';

    protected string $modelClass = ErpAsset::class;

    protected string $titleColumn = 'name';

    protected array $statuses = [
        'draft' => 'Draft',
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'active' => 'Aktif',
        'scheduled' => 'Terjadwal',
        'in_progress' => 'Diproses',
        'done' => 'Selesai',
        'completed' => 'Selesai',
        'expired' => 'Kedaluwarsa',
        'cancelled' => 'Dibatalkan',
        'disposed' => 'Dihapus',
    ];

    protected array $pages = [
        'assets' => ['kind' => 'asset', 'title' => 'Data Aset', 'singular' => 'Aset'],
        'registration' => ['kind' => 'asset', 'title' => 'Registrasi & Penerimaan', 'singular' => 'Registrasi Aset'],
        'mutations' => ['kind' => 'mutation', 'title' => 'Mutasi & Serah Terima', 'singular' => 'Mutasi Aset'],
        'maintenance' => ['kind' => 'maintenance', 'title' => 'Maintenance & Garansi', 'singular' => 'Maintenance'],
        'licenses' => ['kind' => 'license', 'title' => 'Lisensi Software', 'singular' => 'Lisensi'],
        'opname' => ['kind' => 'opname', 'title' => 'Stock Opname', 'singular' => 'Opname'],
        'disposal' => ['kind' => 'disposal', 'title' => 'Penghapusan Aset', 'singular' => 'Penghapusan'],
        'master' => ['kind' => 'master', 'title' => 'Master Aset', 'singular' => 'Master Aset'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Aset', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'mutations' => ErpAssetMutation::class,
            'maintenance' => ErpAssetMaintenance::class,
            'licenses' => ErpSoftwareLicense::class,
            'opname' => ErpAssetOpname::class,
            'disposal' => ErpAssetDisposal::class,
            'master' => ErpAssetCategory::class,
            default => ErpAsset::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpAsset::class;
    }

    protected function usesKindColumn(string $page): bool
    {
        return $page === 'assets';
    }

    protected function titleColumnFor(string $page): string
    {
        return match ($page) {
            'mutations', 'maintenance', 'disposal' => 'asset_name',
            'opname' => 'period',
            'licenses' => 'name',
            default => 'name',
        };
    }

    protected function queryFor(string $page)
    {
        if ($page === 'registration') {
            return ErpAsset::query()->where('status', 'draft');
        }

        return parent::queryFor($page);
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'assets' => $this->withStatus([
                'name' => ['label' => 'Nama Aset', 'type' => 'text', 'required' => true, 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'select', 'table' => true, 'options' => [
                    'hardware' => 'Hardware', 'software' => 'Software', 'network' => 'Jaringan',
                    'furniture' => 'Furniture', 'other' => 'Lainnya',
                ]],
                'brand' => ['label' => 'Merk', 'type' => 'text'],
                'model' => ['label' => 'Model', 'type' => 'text'],
                'serial_number' => ['label' => 'Serial Number', 'type' => 'text', 'table' => true],
                'location' => ['label' => 'Lokasi', 'type' => 'text', 'table' => true],
                'condition' => ['label' => 'Kondisi', 'type' => 'select', 'table' => true, 'options' => [
                    'good' => 'Baik', 'minor_damage' => 'Rusak Ringan', 'major_damage' => 'Rusak Berat',
                ]],
                'assigned_to' => ['label' => 'Ditugaskan Kepada', 'type' => 'text', 'table' => true],
                'purchase_date' => ['label' => 'Tanggal Beli', 'type' => 'date', 'table' => true],
                'purchase_price' => ['label' => 'Harga Beli', 'type' => 'currency', 'table' => true],
                'warranty_end' => ['label' => 'Garansi Berakhir', 'type' => 'date'],
                'next_maintenance_at' => ['label' => 'Maintenance Berikutnya', 'type' => 'date', 'table' => true],
            ]),

            'registration' => $this->withStatus([
                'name' => ['label' => 'Nama Aset', 'type' => 'text', 'required' => true, 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'select', 'table' => true, 'options' => [
                    'hardware' => 'Hardware', 'software' => 'Software', 'network' => 'Jaringan',
                    'furniture' => 'Furniture', 'other' => 'Lainnya',
                ]],
                'serial_number' => ['label' => 'Serial Number', 'type' => 'text', 'table' => true],
                'location' => ['label' => 'Lokasi Awal', 'type' => 'text', 'table' => true],
                'purchase_date' => ['label' => 'Tanggal Beli', 'type' => 'date', 'table' => true],
                'purchase_price' => ['label' => 'Harga Beli', 'type' => 'currency', 'table' => true],
                'warranty_end' => ['label' => 'Garansi Berakhir', 'type' => 'date', 'table' => true],
            ]),

            'mutations' => $this->withStatus([
                'asset_id' => ['label' => 'Aset', 'type' => 'select', 'options' => $this->assetOptions()],
                'asset_name' => ['label' => 'Nama Aset', 'type' => 'text', 'table' => true],
                'from_location' => ['label' => 'Lokasi Asal', 'type' => 'text', 'table' => true],
                'to_location' => ['label' => 'Lokasi Tujuan', 'type' => 'text', 'table' => true],
                'from_user' => ['label' => 'PIC Asal', 'type' => 'text', 'table' => true],
                'to_user' => ['label' => 'PIC Tujuan', 'type' => 'text', 'table' => true],
                'mutation_date' => ['label' => 'Tanggal Mutasi', 'type' => 'date', 'table' => true],
                'document_number' => ['label' => 'No. Berita Acara', 'type' => 'text', 'table' => true],
                'reason' => ['label' => 'Alasan Mutasi', 'type' => 'textarea', 'rows' => 3],
            ]),

            'maintenance' => $this->withStatus([
                'asset_id' => ['label' => 'Aset', 'type' => 'select', 'options' => $this->assetOptions()],
                'asset_name' => ['label' => 'Nama Aset', 'type' => 'text', 'table' => true],
                'type' => ['label' => 'Jenis', 'type' => 'select', 'table' => true, 'options' => [
                    'preventive' => 'Preventif', 'corrective' => 'Korektif', 'calibration' => 'Kalibrasi',
                ]],
                'scheduled_at' => ['label' => 'Jadwal', 'type' => 'date', 'table' => true],
                'performed_at' => ['label' => 'Tanggal Pelaksanaan', 'type' => 'date', 'table' => true],
                'vendor' => ['label' => 'Vendor / Teknisi', 'type' => 'text', 'table' => true],
                'cost' => ['label' => 'Biaya', 'type' => 'currency', 'table' => true],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3],
                'result' => ['label' => 'Hasil', 'type' => 'textarea', 'rows' => 2],
                'next_schedule_at' => ['label' => 'Jadwal Berikutnya', 'type' => 'date', 'table' => true],
            ]),

            'licenses' => $this->withStatus([
                'name' => ['label' => 'Nama Lisensi', 'type' => 'text', 'required' => true, 'table' => true],
                'vendor' => ['label' => 'Vendor', 'type' => 'text', 'table' => true],
                'license_key' => ['label' => 'Kunci Lisensi', 'type' => 'text'],
                'seats_total' => ['label' => 'Total Seat', 'type' => 'number', 'table' => true],
                'seats_used' => ['label' => 'Seat Terpakai', 'type' => 'number', 'table' => true],
                'valid_from' => ['label' => 'Berlaku Dari', 'type' => 'date', 'table' => true],
                'valid_until' => ['label' => 'Berlaku Sampai', 'type' => 'date', 'table' => true],
                'assigned_to' => ['label' => 'Ditugaskan Kepada', 'type' => 'text', 'table' => true],
                'cost' => ['label' => 'Biaya', 'type' => 'currency', 'table' => true],
            ]),

            'opname' => $this->withStatus([
                'period' => ['label' => 'Periode', 'type' => 'text', 'required' => true, 'table' => true],
                'location' => ['label' => 'Lokasi', 'type' => 'text', 'table' => true],
                'started_at' => ['label' => 'Mulai', 'type' => 'date', 'table' => true],
                'closed_at' => ['label' => 'Selesai', 'type' => 'date', 'table' => true],
            ]),

            'disposal' => $this->withStatus([
                'asset_id' => ['label' => 'Aset', 'type' => 'select', 'options' => $this->assetOptions()],
                'asset_name' => ['label' => 'Nama Aset', 'type' => 'text', 'table' => true],
                'disposal_date' => ['label' => 'Tanggal Penghapusan', 'type' => 'date', 'table' => true],
                'method' => ['label' => 'Metode', 'type' => 'select', 'table' => true, 'options' => [
                    'sold' => 'Dijual', 'donated' => 'Dihibahkan', 'destroyed' => 'Dimusnahkan', 'write_off' => 'Write Off',
                ]],
                'sale_value' => ['label' => 'Nilai Jual', 'type' => 'currency', 'table' => true],
                'document_number' => ['label' => 'No. Berita Acara', 'type' => 'text', 'table' => true],
                'reason' => ['label' => 'Alasan', 'type' => 'textarea', 'rows' => 3],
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

    protected function assetOptions(): array
    {
        return ErpAsset::query()->orderBy('name')->pluck('name', 'id')->all();
    }

    protected function prepareData(array $data, string $page): array
    {
        if (in_array($page, ['mutations', 'maintenance', 'disposal'], true) && ! empty($data['asset_id'])) {
            $data['asset_name'] = ErpAsset::whereKey($data['asset_id'])->value('name') ?? ($data['asset_name'] ?? null);
        }

        return $data;
    }

    public function dashboard()
    {
        $pageCounts = [
            'assets' => ErpAsset::where('kind', 'asset')->count(),
            'registration' => ErpAsset::where('status', 'draft')->count(),
            'mutations' => ErpAssetMutation::count(),
            'maintenance' => ErpAssetMaintenance::count(),
            'licenses' => ErpSoftwareLicense::count(),
            'opname' => ErpAssetOpname::count(),
            'disposal' => ErpAssetDisposal::count(),
            'master' => ErpAssetCategory::count() + ErpAssetLocation::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpAsset::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpAsset::count(),
            'recent' => ErpAsset::latest('id')->limit(6)->get(),
            'titleColumn' => 'name',
            'kpis' => [
                ['label' => 'Nilai Aset', 'value' => 'Rp '.number_format((float) ErpAsset::sum('purchase_price'), 0, ',', '.')],
                ['label' => 'Maintenance 30 Hari', 'value' => number_format(ErpAssetMaintenance::whereBetween('scheduled_at', [now()->toDateString(), now()->addDays(30)->toDateString()])->count())],
                ['label' => 'Lisensi Akan Habis', 'value' => number_format(ErpSoftwareLicense::whereBetween('valid_until', [now()->toDateString(), now()->addDays(30)->toDateString()])->count())],
                ['label' => 'Aset di Karyawan/Klien', 'value' => number_format(ErpAsset::whereNotNull('assigned_to')->count())],
            ],
        ]);
    }

    public function index(Request $request, string $page)
    {
        if ($page === 'master') {
            return view('erp.asset.master', [
                'moduleKey' => $this->moduleKey,
                'module' => $this->module(),
                'page' => 'master',
                'pageConfig' => $this->pageConfig('master'),
                'categories' => ErpAssetCategory::orderBy('name')->get(),
                'locations' => ErpAssetLocation::orderBy('name')->get(),
            ]);
        }

        return parent::index($request, $page);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:hardware,software,network,furniture,other'],
            'description' => ['nullable', 'string'],
        ]);

        $category = ErpAssetCategory::create($data);
        AuditLog::log('created', ErpAssetCategory::class, $category->id, null, $category->toArray());

        return back()->with('success', 'Kategori aset berhasil ditambahkan.');
    }

    public function storeLocation(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:office,warehouse,branch,client_site'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $location = ErpAssetLocation::create($data);
        AuditLog::log('created', ErpAssetLocation::class, $location->id, null, $location->toArray());

        return back()->with('success', 'Lokasi aset berhasil ditambahkan.');
    }

    public function destroyCategory(int $id)
    {
        $category = ErpAssetCategory::findOrFail($id);
        AuditLog::log('deleted', ErpAssetCategory::class, $category->id, $category->toArray(), null);
        $category->delete();

        return back()->with('success', 'Kategori aset dihapus.');
    }

    public function destroyLocation(int $id)
    {
        $location = ErpAssetLocation::findOrFail($id);
        AuditLog::log('deleted', ErpAssetLocation::class, $location->id, $location->toArray(), null);
        $location->delete();

        return back()->with('success', 'Lokasi aset dihapus.');
    }
}
