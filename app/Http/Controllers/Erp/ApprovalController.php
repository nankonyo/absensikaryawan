<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpApprovalDelegation;
use App\Models\Erp\ErpApprovalRequest;
use App\Models\Erp\ErpApprovalWorkflow;
use Illuminate\Support\Facades\DB;

class ApprovalController extends ErpCrudController
{
    protected string $moduleKey = 'approval';

    protected string $modelClass = ErpApprovalRequest::class;

    protected array $statuses = [
        'draft' => 'Draft',
        'pending' => 'Pending',
        'in_progress' => 'Diproses',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'returned' => 'Dikembalikan',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
    ];

    protected array $pages = [
        'inbox' => ['kind' => 'inbox', 'title' => 'Inbox Approval', 'singular' => 'Approval'],
        'requests' => ['kind' => 'request', 'title' => 'Permintaan Saya', 'singular' => 'Permintaan'],
        'history' => ['kind' => 'history', 'title' => 'Riwayat Approval', 'singular' => 'Riwayat'],
        'delegations' => ['kind' => 'delegation', 'title' => 'Delegasi', 'singular' => 'Delegasi'],
        'workflows' => ['kind' => 'workflow', 'title' => 'Workflow', 'singular' => 'Workflow'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Approval', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'delegations' => ErpApprovalDelegation::class,
            'workflows' => ErpApprovalWorkflow::class,
            default => ErpApprovalRequest::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpApprovalRequest::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return $page === 'workflows' ? 'name' : 'title';
    }


    protected function findRecord(string $page, int $id): \Illuminate\Database\Eloquent\Model
    {
        if (in_array($page, ['inbox', 'requests', 'history'], true)) {
            return ErpApprovalRequest::query()->findOrFail($id);
        }

        return parent::findRecord($page, $id);
    }

    protected function queryFor(string $page)
    {
        return match ($page) {
            'inbox' => ErpApprovalRequest::query()->whereIn('status', ['pending', 'in_progress']),
            'requests' => ErpApprovalRequest::query()->whereIn('status', ['draft', 'pending', 'in_progress']),
            'history' => ErpApprovalRequest::query()->whereIn('status', ['approved', 'rejected', 'returned', 'cancelled']),
            default => parent::queryFor($page),
        };
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'inbox' => $this->withStatus([
                'title' => ['label' => 'Judul Permintaan', 'type' => 'text', 'required' => true, 'table' => true],
                'entity_type' => ['label' => 'Entitas', 'type' => 'text', 'table' => true],
                'module' => ['label' => 'Modul Asal', 'type' => 'text', 'table' => true],
                'requester' => ['label' => 'Pemohon', 'type' => 'text', 'table' => true],
                'approver' => ['label' => 'Approver', 'type' => 'text', 'table' => true],
                'amount' => ['label' => 'Nilai', 'type' => 'currency', 'table' => true],
                'decision' => ['label' => 'Keputusan', 'type' => 'select', 'table' => true, 'options' => [
                    'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'returned' => 'Dikembalikan',
                ]],
            ]),

            'requests' => $this->withStatus([
                'title' => ['label' => 'Judul Permintaan', 'type' => 'text', 'required' => true, 'table' => true],
                'entity_type' => ['label' => 'Entitas', 'type' => 'text', 'table' => true],
                'module' => ['label' => 'Modul Asal', 'type' => 'text', 'table' => true],
                'requester' => ['label' => 'Pemohon', 'type' => 'text', 'table' => true],
                'amount' => ['label' => 'Nilai', 'type' => 'currency', 'table' => true],
                'decision' => ['label' => 'Keputusan', 'type' => 'select', 'table' => true, 'options' => [
                    'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'returned' => 'Dikembalikan',
                ]],
            ]),

            'history' => $this->withStatus([
                'title' => ['label' => 'Judul Permintaan', 'type' => 'text', 'required' => true, 'table' => true],
                'entity_type' => ['label' => 'Entitas', 'type' => 'text', 'table' => true],
                'module' => ['label' => 'Modul Asal', 'type' => 'text', 'table' => true],
                'requester' => ['label' => 'Pemohon', 'type' => 'text', 'table' => true],
                'decision' => ['label' => 'Keputusan', 'type' => 'select', 'table' => true, 'options' => [
                    'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'returned' => 'Dikembalikan',
                ]],
                'acted_at' => ['label' => 'Waktu Aksi', 'type' => 'date', 'table' => true],
            ]),

            'delegations' => $this->withStatus([
                'title' => ['label' => 'Judul Delegasi', 'type' => 'text', 'required' => true, 'table' => true],
                'from_user' => ['label' => 'Dari', 'type' => 'text', 'table' => true],
                'to_user' => ['label' => 'Kepada', 'type' => 'text', 'table' => true],
                'start_date' => ['label' => 'Mulai', 'type' => 'date', 'table' => true],
                'end_date' => ['label' => 'Selesai', 'type' => 'date', 'table' => true],
            ]),

            'workflows' => $this->withStatus([
                'name' => ['label' => 'Nama Workflow', 'type' => 'text', 'required' => true, 'table' => true],
                'entity_type' => ['label' => 'Entitas', 'type' => 'text', 'table' => true],
                'module' => ['label' => 'Modul', 'type' => 'text', 'table' => true],
                'approver_role' => ['label' => 'Role Approver', 'type' => 'text', 'table' => true],
                'min_amount' => ['label' => 'Nominal Min', 'type' => 'currency', 'table' => true],
                'max_amount' => ['label' => 'Nominal Max', 'type' => 'currency', 'table' => true],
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
            'inbox' => ErpApprovalRequest::whereIn('status', ['pending', 'in_progress'])->count(),
            'requests' => ErpApprovalRequest::whereIn('status', ['draft', 'pending', 'in_progress'])->count(),
            'history' => ErpApprovalRequest::whereIn('status', ['approved', 'rejected', 'returned', 'cancelled'])->count(),
            'delegations' => ErpApprovalDelegation::count(),
            'workflows' => ErpApprovalWorkflow::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpApprovalRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpApprovalRequest::count(),
            'recent' => ErpApprovalRequest::latest('id')->limit(6)->get(),
            'titleColumn' => 'title',
            'kpis' => [
                ['label' => 'Menunggu Approval', 'value' => number_format($pageCounts['inbox'])],
                ['label' => 'Disetujui', 'value' => number_format(ErpApprovalRequest::where('status', 'approved')->count())],
                ['label' => 'Ditolak', 'value' => number_format(ErpApprovalRequest::where('status', 'rejected')->count())],
                ['label' => 'Delegasi Aktif', 'value' => number_format(ErpApprovalDelegation::where('status', 'active')->count())],
            ],
        ]);
    }
}
