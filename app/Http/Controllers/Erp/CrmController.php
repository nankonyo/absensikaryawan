<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpCrmActivity;
use App\Models\Erp\ErpCrmLead;
use App\Models\Erp\ErpCrmOpportunity;
use App\Models\Erp\ErpCrmQuotation;
use App\Models\Erp\ErpCrmRecord;
use App\Models\Erp\ErpCrmTarget;
use Illuminate\Support\Facades\DB;

class CrmController extends ErpCrudController
{
    protected string $moduleKey = 'crm';

    protected string $modelClass = ErpCrmRecord::class;

    protected string $titleColumn = 'name';

    protected array $statuses = [
        'draft' => 'Draft',
        'new' => 'Baru',
        'qualified' => 'Qualified',
        'open' => 'Open',
        'won' => 'Won',
        'lost' => 'Lost',
        'planned' => 'Direncanakan',
        'done' => 'Selesai',
        'active' => 'Aktif',
        'cancelled' => 'Dibatalkan',
    ];

    protected array $pages = [
        'clients' => ['kind' => 'client', 'title' => 'Klien & Daerah', 'singular' => 'Klien'],
        'leads' => ['kind' => 'lead', 'title' => 'Lead', 'singular' => 'Lead'],
        'opportunities' => ['kind' => 'opportunity', 'title' => 'Opportunity', 'singular' => 'Opportunity'],
        'activities' => ['kind' => 'activity', 'title' => 'Aktivitas Sales', 'singular' => 'Aktivitas'],
        'quotations' => ['kind' => 'quotation', 'title' => 'Penawaran', 'singular' => 'Penawaran'],
        'targets' => ['kind' => 'target', 'title' => 'Target Sales', 'singular' => 'Target'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan CRM', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'leads' => ErpCrmLead::class,
            'opportunities' => ErpCrmOpportunity::class,
            'activities' => ErpCrmActivity::class,
            'quotations' => ErpCrmQuotation::class,
            'targets' => ErpCrmTarget::class,
            default => ErpCrmRecord::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpCrmRecord::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return $page === 'clients' || $page === 'reports' ? 'name' : 'title';
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'clients' => $this->withStatus([
                'name' => ['label' => 'Nama Klien', 'type' => 'text', 'required' => true, 'table' => true],
                'client_type' => ['label' => 'Tipe Klien', 'type' => 'select', 'table' => true, 'options' => [
                    'pemda' => 'Pemda', 'opd' => 'OPD/Dinas', 'badan' => 'Badan', 'kecamatan' => 'Kecamatan',
                    'desa' => 'Desa', 'swasta' => 'Swasta',
                ]],
                'contact_person' => ['label' => 'Kontak Person', 'type' => 'text', 'table' => true],
                'phone' => ['label' => 'Telepon', 'type' => 'tel'],
                'email' => ['label' => 'Email', 'type' => 'email'],
                'province' => ['label' => 'Provinsi', 'type' => 'text', 'table' => true],
                'city' => ['label' => 'Kota/Kabupaten', 'type' => 'text', 'table' => true],
                'address' => ['label' => 'Alamat', 'type' => 'textarea', 'rows' => 3],
            ]),

            'leads' => $this->withStatus([
                'title' => ['label' => 'Nama Lead', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien / Daerah', 'type' => 'text', 'table' => true],
                'source' => ['label' => 'Sumber', 'type' => 'text', 'table' => true],
                'contact_person' => ['label' => 'Kontak', 'type' => 'text', 'table' => true],
                'phone' => ['label' => 'Telepon', 'type' => 'tel'],
                'email' => ['label' => 'Email', 'type' => 'email'],
                'estimated_value' => ['label' => 'Estimasi Nilai', 'type' => 'currency', 'table' => true],
            ]),

            'opportunities' => $this->withStatus([
                'title' => ['label' => 'Judul Peluang', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien / Daerah', 'type' => 'text', 'table' => true],
                'stage' => ['label' => 'Tahap', 'type' => 'select', 'table' => true, 'options' => [
                    'prospecting' => 'Prospecting', 'qualification' => 'Qualification',
                    'proposal' => 'Proposal', 'negotiation' => 'Negotiation',
                    'won' => 'Won', 'lost' => 'Lost',
                ]],
                'estimated_value' => ['label' => 'Estimasi Nilai', 'type' => 'currency', 'table' => true],
                'probability' => ['label' => 'Probabilitas (%)', 'type' => 'number', 'table' => true],
                'expected_close_date' => ['label' => 'Perkiraan Closing', 'type' => 'date', 'table' => true],
                'owner' => ['label' => 'Owner / Sales', 'type' => 'text', 'table' => true],
            ]),

            'activities' => $this->withStatus([
                'title' => ['label' => 'Judul Aktivitas', 'type' => 'text', 'required' => true, 'table' => true],
                'activity_type' => ['label' => 'Jenis', 'type' => 'select', 'table' => true, 'options' => [
                    'call' => 'Telepon', 'meeting' => 'Meeting', 'visit' => 'Kunjungan',
                    'presentation' => 'Presentasi', 'email' => 'Email',
                ]],
                'client_name' => ['label' => 'Klien / Daerah', 'type' => 'text', 'table' => true],
                'scheduled_at' => ['label' => 'Jadwal', 'type' => 'date', 'table' => true],
                'owner' => ['label' => 'PIC', 'type' => 'text', 'table' => true],
                'outcome' => ['label' => 'Hasil', 'type' => 'textarea', 'rows' => 3],
            ]),

            'quotations' => $this->withStatus([
                'title' => ['label' => 'Judul Penawaran', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien / Daerah', 'type' => 'text', 'table' => true],
                'quotation_number' => ['label' => 'No. Penawaran', 'type' => 'text', 'table' => true],
                'quotation_date' => ['label' => 'Tanggal', 'type' => 'date', 'table' => true],
                'valid_until' => ['label' => 'Berlaku Sampai', 'type' => 'date', 'table' => true],
                'total_amount' => ['label' => 'Nilai Penawaran', 'type' => 'currency', 'table' => true],
            ]),

            'targets' => $this->withStatus([
                'title' => ['label' => 'Judul Target', 'type' => 'text', 'required' => true, 'table' => true],
                'owner' => ['label' => 'Sales', 'type' => 'text', 'table' => true],
                'period' => ['label' => 'Periode', 'type' => 'text', 'table' => true],
                'target_amount' => ['label' => 'Target', 'type' => 'currency', 'table' => true],
                'achieved_amount' => ['label' => 'Tercapai', 'type' => 'currency', 'table' => true],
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
            'clients' => ErpCrmRecord::count(),
            'leads' => ErpCrmLead::count(),
            'opportunities' => ErpCrmOpportunity::count(),
            'activities' => ErpCrmActivity::count(),
            'quotations' => ErpCrmQuotation::count(),
            'targets' => ErpCrmTarget::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpCrmRecord::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => array_sum($pageCounts),
            'recent' => ErpCrmRecord::latest('id')->limit(6)->get(),
            'titleColumn' => 'name',
            'kpis' => [
                ['label' => 'Total Klien', 'value' => number_format(ErpCrmRecord::count())],
                ['label' => 'Nilai Pipeline', 'value' => 'Rp '.number_format((float) ErpCrmOpportunity::sum('estimated_value'), 0, ',', '.')],
                ['label' => 'Menang (Won)', 'value' => number_format(ErpCrmOpportunity::where('stage', 'won')->count())],
                ['label' => 'Target Sales', 'value' => 'Rp '.number_format((float) ErpCrmTarget::sum('target_amount'), 0, ',', '.')],
            ],
        ]);
    }
}
