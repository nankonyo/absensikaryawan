<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpKbArticle;
use App\Models\Erp\ErpSlaPolicy;
use App\Models\Erp\ErpSupportTeam;
use App\Models\Erp\ErpTicket;
use App\Models\Erp\ErpTicketVisit;
use Illuminate\Support\Facades\DB;

class HelpdeskController extends ErpCrudController
{
    protected string $moduleKey = 'helpdesk';

    protected string $modelClass = ErpTicket::class;

    protected string $titleColumn = 'subject';

    protected array $statuses = [
        'draft' => 'Draft',
        'new' => 'Baru',
        'open' => 'Terbuka',
        'in_progress' => 'Diproses',
        'waiting_customer' => 'Menunggu Klien',
        'escalated' => 'Eskalasi',
        'resolved' => 'Selesai',
        'closed' => 'Ditutup',
        'cancelled' => 'Dibatalkan',
        'scheduled' => 'Terjadwal',
        'done' => 'Selesai',
        'active' => 'Aktif',
        'inactive' => 'Tidak Aktif',
        'published' => 'Dipublikasikan',
    ];

    protected array $pages = [
        'tickets' => ['kind' => 'ticket', 'title' => 'Tiket Support', 'singular' => 'Tiket'],
        'visits' => ['kind' => 'visit', 'title' => 'Kunjungan Lapangan', 'singular' => 'Kunjungan'],
        'kb' => ['kind' => 'kb', 'title' => 'Knowledge Base', 'singular' => 'Artikel'],
        'sla' => ['kind' => 'sla', 'title' => 'SLA', 'singular' => 'SLA'],
        'team' => ['kind' => 'team', 'title' => 'Tim Support', 'singular' => 'Anggota Tim'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Helpdesk', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'visits' => ErpTicketVisit::class,
            'kb' => ErpKbArticle::class,
            'sla' => ErpSlaPolicy::class,
            'team' => ErpSupportTeam::class,
            default => ErpTicket::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpTicket::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return match ($page) {
            'tickets', 'reports' => 'subject',
            'team' => 'name',
            default => 'title',
        };
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'tickets' => $this->withStatus([
                'subject' => ['label' => 'Subjek', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien / Daerah', 'type' => 'text', 'table' => true],
                'project_name' => ['label' => 'Proyek', 'type' => 'text', 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'select', 'table' => true, 'options' => [
                    'bug' => 'Bug', 'gangguan' => 'Gangguan', 'permintaan_data' => 'Permintaan Data',
                    'training' => 'Training', 'other' => 'Lainnya',
                ]],
                'priority' => ['label' => 'Prioritas', 'type' => 'select', 'table' => true, 'options' => [
                    'low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical',
                ]],
                'reporter' => ['label' => 'Pelapor', 'type' => 'text', 'table' => true],
                'assignee' => ['label' => 'Engineer', 'type' => 'text', 'table' => true],
                'sla_due' => ['label' => 'Batas SLA', 'type' => 'date', 'table' => true],
                'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 4],
                'resolution' => ['label' => 'Resolusi', 'type' => 'textarea', 'rows' => 3],
            ]),

            'visits' => $this->withStatus([
                'title' => ['label' => 'Judul Kunjungan', 'type' => 'text', 'required' => true, 'table' => true],
                'ticket_ref' => ['label' => 'Ref. Tiket', 'type' => 'text', 'table' => true],
                'visit_date' => ['label' => 'Tanggal Kunjungan', 'type' => 'date', 'table' => true],
                'location' => ['label' => 'Lokasi', 'type' => 'text', 'table' => true],
                'technician' => ['label' => 'Teknisi', 'type' => 'text', 'table' => true],
            ]),

            'kb' => $this->withStatus([
                'title' => ['label' => 'Judul Artikel', 'type' => 'text', 'required' => true, 'table' => true],
                'category' => ['label' => 'Kategori', 'type' => 'text', 'table' => true],
                'problem' => ['label' => 'Masalah', 'type' => 'textarea', 'rows' => 3],
                'solution' => ['label' => 'Solusi', 'type' => 'textarea', 'rows' => 5],
                'tags' => ['label' => 'Tags', 'type' => 'text', 'table' => true],
                'is_published' => ['label' => 'Terbitkan', 'type' => 'checkbox', 'table' => true],
            ]),

            'sla' => $this->withStatus([
                'title' => ['label' => 'Nama SLA', 'type' => 'text', 'required' => true, 'table' => true],
                'client_name' => ['label' => 'Klien', 'type' => 'text', 'table' => true],
                'priority' => ['label' => 'Prioritas', 'type' => 'select', 'table' => true, 'options' => [
                    'low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical',
                ]],
                'response_hours' => ['label' => 'Response (jam)', 'type' => 'number', 'table' => true],
                'resolution_hours' => ['label' => 'Resolusi (jam)', 'type' => 'number', 'table' => true],
            ]),

            'team' => $this->withStatus([
                'name' => ['label' => 'Nama', 'type' => 'text', 'required' => true, 'table' => true],
                'role' => ['label' => 'Role', 'type' => 'text', 'table' => true],
                'email' => ['label' => 'Email', 'type' => 'email', 'table' => true],
                'phone' => ['label' => 'Telepon', 'type' => 'tel', 'table' => true],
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
            'tickets' => ErpTicket::count(),
            'visits' => ErpTicketVisit::count(),
            'kb' => ErpKbArticle::count(),
            'sla' => ErpSlaPolicy::count(),
            'team' => ErpSupportTeam::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpTicket::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => ErpTicket::count(),
            'recent' => ErpTicket::latest('id')->limit(6)->get(),
            'titleColumn' => 'subject',
            'kpis' => [
                ['label' => 'Tiket Terbuka', 'value' => number_format(ErpTicket::whereIn('status', ['new', 'open', 'in_progress'])->count())],
                ['label' => 'Tiket Critical', 'value' => number_format(ErpTicket::where('priority', 'critical')->count())],
                ['label' => 'Kunjungan Terjadwal', 'value' => number_format(ErpTicketVisit::where('status', 'scheduled')->count())],
                ['label' => 'Artikel KB', 'value' => number_format(ErpKbArticle::count())],
            ],
        ]);
    }
}
