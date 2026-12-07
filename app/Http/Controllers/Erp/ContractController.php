<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpContract;
use App\Models\Erp\ErpContractAddendum;
use App\Models\Erp\ErpContractGuarantee;
use App\Models\Erp\ErpContractMilestone;
use App\Models\Erp\ErpContractObligation;
use Illuminate\Support\Facades\DB;

class ContractController extends ErpCrudController
{
    protected string $moduleKey = 'contract';

    protected string $modelClass = ErpContract::class;

    protected array $statuses = [
        'draft' => 'Draft',
        'review' => 'Review',
        'approved' => 'Disetujui',
        'active' => 'Aktif',
        'expired' => 'Kedaluwarsa',
        'completed' => 'Selesai',
        'terminated' => 'Dihentikan',
        'cancelled' => 'Dibatalkan',
        'pending' => 'Pending',
        'done' => 'Selesai',
    ];

    protected array $pages = [
        'contracts' => ['kind' => 'contract', 'title' => 'Daftar Kontrak', 'singular' => 'Kontrak'],
        'addendums' => ['kind' => 'addendum', 'title' => 'Addendum', 'singular' => 'Addendum'],
        'milestones' => ['kind' => 'milestone', 'title' => 'Milestone & Termin', 'singular' => 'Milestone'],
        'guarantees' => ['kind' => 'guarantee', 'title' => 'Jaminan & Retensi', 'singular' => 'Jaminan'],
        'obligations' => ['kind' => 'obligation', 'title' => 'Kalender Kewajiban', 'singular' => 'Kewajiban'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Kontrak', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'addendums' => ErpContractAddendum::class,
            'milestones' => ErpContractMilestone::class,
            'guarantees' => ErpContractGuarantee::class,
            'obligations' => ErpContractObligation::class,
            default => ErpContract::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpContract::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return $page === 'milestones' ? 'name' : 'title';
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'contracts' => $this->withStatus([
                'title' => ['label' => 'Judul Kontrak', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien / Instansi', 'type' => 'text', 'table' => true],
                'contract_number' => ['label' => 'No. Kontrak', 'type' => 'text', 'table' => true],
                'start_date' => ['label' => 'Tanggal Mulai', 'type' => 'date', 'table' => true],
                'end_date' => ['label' => 'Tanggal Berakhir', 'type' => 'date', 'table' => true],
                'contract_value' => ['label' => 'Nilai Kontrak', 'type' => 'currency', 'table' => true],
                'retention_rate' => ['label' => 'Retensi (%)', 'type' => 'number'],
            ]),

            'addendums' => $this->withStatus([
                'title' => ['label' => 'Judul Addendum', 'type' => 'text', 'required' => true, 'table' => true],
                'contract_ref' => ['label' => 'Ref. Kontrak', 'type' => 'text', 'table' => true],
                'addendum_number' => ['label' => 'No. Addendum', 'type' => 'text', 'table' => true],
                'addendum_date' => ['label' => 'Tanggal', 'type' => 'date', 'table' => true],
                'value_change' => ['label' => 'Perubahan Nilai', 'type' => 'currency', 'table' => true],
            ]),

            'milestones' => $this->withStatus([
                'name' => ['label' => 'Nama Milestone', 'type' => 'text', 'required' => true, 'table' => true],
                'contract_ref' => ['label' => 'Ref. Kontrak', 'type' => 'text', 'table' => true],
                'due_date' => ['label' => 'Jatuh Tempo', 'type' => 'date', 'table' => true],
                'amount' => ['label' => 'Nilai', 'type' => 'currency', 'table' => true],
            ]),

            'guarantees' => $this->withStatus([
                'title' => ['label' => 'Judul Jaminan', 'type' => 'text', 'required' => true, 'table' => true],
                'contract_ref' => ['label' => 'Ref. Kontrak', 'type' => 'text', 'table' => true],
                'guarantee_number' => ['label' => 'No. Jaminan', 'type' => 'text', 'table' => true],
                'issuer_bank' => ['label' => 'Bank Penerbit', 'type' => 'text', 'table' => true],
                'amount' => ['label' => 'Nilai', 'type' => 'currency', 'table' => true],
                'start_date' => ['label' => 'Berlaku Dari', 'type' => 'date'],
                'end_date' => ['label' => 'Berlaku Sampai', 'type' => 'date', 'table' => true],
            ]),

            'obligations' => $this->withStatus([
                'title' => ['label' => 'Judul Kewajiban', 'type' => 'text', 'required' => true, 'table' => true],
                'contract_ref' => ['label' => 'Ref. Kontrak', 'type' => 'text', 'table' => true],
                'due_date' => ['label' => 'Jatuh Tempo', 'type' => 'date', 'table' => true],
                'responsible' => ['label' => 'Penanggung Jawab', 'type' => 'text', 'table' => true],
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
            'contracts' => ErpContract::count(),
            'addendums' => ErpContractAddendum::count(),
            'milestones' => ErpContractMilestone::count(),
            'guarantees' => ErpContractGuarantee::count(),
            'obligations' => ErpContractObligation::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpContract::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpContract::count(),
            'recent' => ErpContract::latest('id')->limit(6)->get(),
            'titleColumn' => 'title',
            'kpis' => [
                ['label' => 'Nilai Kontrak', 'value' => 'Rp '.number_format((float) ErpContract::sum('contract_value'), 0, ',', '.')],
                ['label' => 'Kontrak Aktif', 'value' => number_format(ErpContract::where('status', 'active')->count())],
                ['label' => 'Milestone 30 Hari', 'value' => number_format(ErpContractMilestone::whereBetween('due_date', [now()->toDateString(), now()->addDays(30)->toDateString()])->count())],
                ['label' => 'Jaminan Akan Habis', 'value' => number_format(ErpContractGuarantee::whereBetween('end_date', [now()->toDateString(), now()->addDays(30)->toDateString()])->count())],
            ],
        ]);
    }
}
