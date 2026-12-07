<?php

namespace App\Http\Controllers\Erp;

use App\Models\Erp\ErpIncomingLetter;
use App\Models\Erp\ErpLetterArchive;
use App\Models\Erp\ErpLetterDisposition;
use App\Models\Erp\ErpLetterTemplate;
use App\Models\Erp\ErpOutgoingLetter;
use App\Models\Erp\ErpRegionalLetter;
use Illuminate\Support\Facades\DB;

class CorrespondenceController extends ErpCrudController
{
    protected string $moduleKey = 'correspondence';

    protected string $modelClass = ErpOutgoingLetter::class;

    protected string $titleColumn = 'subject';

    protected array $statuses = [
        'draft' => 'Draft',
        'review' => 'Review',
        'approved' => 'Disetujui',
        'signed' => 'Ditandatangani',
        'sent' => 'Terkirim',
        'archived' => 'Diarsipkan',
        'pending' => 'Pending',
        'in_progress' => 'Diproses',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
    ];

    protected array $pages = [
        'outgoing' => ['kind' => 'outgoing', 'title' => 'Surat Keluar', 'singular' => 'Surat Keluar'],
        'incoming' => ['kind' => 'incoming', 'title' => 'Surat Masuk', 'singular' => 'Surat Masuk'],
        'regional' => ['kind' => 'regional', 'title' => 'Surat ke Daerah', 'singular' => 'Surat Daerah'],
        'dispositions' => ['kind' => 'disposition', 'title' => 'Disposisi', 'singular' => 'Disposisi'],
        'templates' => ['kind' => 'template', 'title' => 'Template Surat', 'singular' => 'Template'],
        'archive' => ['kind' => 'archive', 'title' => 'Arsip Surat', 'singular' => 'Arsip'],
        'reports' => ['kind' => 'report', 'title' => 'Laporan Persuratan', 'singular' => 'Laporan', 'readonly' => true],
    ];

    protected function usesKindColumn(string $page): bool
    {
        return false;
    }

    protected function modelFor(string $page): string
    {
        return match ($page) {
            'incoming' => ErpIncomingLetter::class,
            'regional' => ErpRegionalLetter::class,
            'dispositions' => ErpLetterDisposition::class,
            'templates' => ErpLetterTemplate::class,
            'archive' => ErpLetterArchive::class,
            default => ErpOutgoingLetter::class,
        };
    }

    protected function dashboardModel(): string
    {
        return ErpOutgoingLetter::class;
    }

    protected function titleColumnFor(string $page): string
    {
        return match ($page) {
            'templates' => 'name',
            'dispositions', 'archive' => 'title',
            default => 'subject',
        };
    }

    protected function fieldsFor(string $page): array
    {
        return match ($page) {
            'outgoing' => $this->withStatus([
                'subject' => ['label' => 'Perihal', 'type' => 'text', 'required' => true, 'table' => true],
                'letter_number' => ['label' => 'Nomor Surat', 'type' => 'text', 'table' => true],
                'recipient' => ['label' => 'Tujuan', 'type' => 'text', 'table' => true],
                'recipient_organization' => ['label' => 'Instansi Tujuan', 'type' => 'text', 'table' => true],
                'letter_date' => ['label' => 'Tanggal Surat', 'type' => 'date', 'table' => true],
                'classification' => ['label' => 'Klasifikasi', 'type' => 'text'],
                'body' => ['label' => 'Isi Surat', 'type' => 'textarea', 'rows' => 6],
            ]),

            'incoming' => $this->withStatus([
                'subject' => ['label' => 'Perihal', 'type' => 'text', 'required' => true, 'table' => true],
                'sender' => ['label' => 'Pengirim', 'type' => 'text', 'table' => true],
                'letter_number' => ['label' => 'Nomor Surat', 'type' => 'text', 'table' => true],
                'register_number' => ['label' => 'No. Register', 'type' => 'text', 'table' => true],
                'letter_date' => ['label' => 'Tanggal Surat', 'type' => 'date'],
                'received_date' => ['label' => 'Tanggal Diterima', 'type' => 'date', 'table' => true],
                'summary' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 4],
            ]),

            'regional' => $this->withStatus([
                'subject' => ['label' => 'Perihal', 'type' => 'text', 'required' => true, 'table' => true],
                'region' => ['label' => 'Daerah', 'type' => 'text', 'table' => true],
                'opd_name' => ['label' => 'OPD / Dinas', 'type' => 'text', 'table' => true],
                'letter_number' => ['label' => 'Nomor Surat', 'type' => 'text', 'table' => true],
                'letter_date' => ['label' => 'Tanggal Surat', 'type' => 'date', 'table' => true],
                'purpose' => ['label' => 'Maksud / Tujuan', 'type' => 'textarea', 'rows' => 4],
            ]),

            'dispositions' => $this->withStatus([
                'title' => ['label' => 'Judul Disposisi', 'type' => 'text', 'required' => true, 'table' => true],
                'letter_reference' => ['label' => 'Ref. Surat', 'type' => 'text', 'table' => true],
                'from_user' => ['label' => 'Dari', 'type' => 'text', 'table' => true],
                'to_user' => ['label' => 'Kepada', 'type' => 'text', 'table' => true],
                'due_date' => ['label' => 'Batas Waktu', 'type' => 'date', 'table' => true],
                'instruction' => ['label' => 'Instruksi', 'type' => 'textarea', 'rows' => 4],
            ]),

            'templates' => $this->withStatus([
                'name' => ['label' => 'Nama Template', 'type' => 'text', 'required' => true, 'table' => true],
                'classification' => ['label' => 'Klasifikasi', 'type' => 'text', 'table' => true],
                'subject_template' => ['label' => 'Template Perihal', 'type' => 'text', 'table' => true],
                'body_template' => ['label' => 'Template Isi', 'type' => 'textarea', 'rows' => 8],
            ]),

            'archive' => $this->withStatus([
                'title' => ['label' => 'Judul Arsip', 'type' => 'text', 'required' => true, 'table' => true],
                'reference_number' => ['label' => 'Nomor Referensi', 'type' => 'text', 'table' => true],
                'archive_date' => ['label' => 'Tanggal Arsip', 'type' => 'date', 'table' => true],
                'retention_until' => ['label' => 'Retensi Sampai', 'type' => 'date', 'table' => true],
                'location' => ['label' => 'Lokasi Arsip', 'type' => 'text', 'table' => true],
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
            'outgoing' => ErpOutgoingLetter::count(),
            'incoming' => ErpIncomingLetter::count(),
            'regional' => ErpRegionalLetter::count(),
            'dispositions' => ErpLetterDisposition::count(),
            'templates' => ErpLetterTemplate::count(),
            'archive' => ErpLetterArchive::count(),
            'reports' => 0,
        ];

        $statusCounts = ErpOutgoingLetter::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        return view('erp.dashboard', [
            'moduleKey' => $this->moduleKey,
            'module' => $this->module(),
            'pages' => $this->pages,
            'pageCounts' => $pageCounts,
            'statuses' => $this->statuses,
            'statusCounts' => $statusCounts,
            'total' => array_sum($pageCounts),
            'recent' => ErpOutgoingLetter::latest('id')->limit(6)->get(),
            'titleColumn' => 'subject',
            'kpis' => [
                ['label' => 'Surat Keluar Terkirim', 'value' => number_format(ErpOutgoingLetter::where('status', 'sent')->count())],
                ['label' => 'Surat Masuk', 'value' => number_format(ErpIncomingLetter::count())],
                ['label' => 'Surat ke Daerah', 'value' => number_format(ErpRegionalLetter::count())],
                ['label' => 'Disposisi Pending', 'value' => number_format(ErpLetterDisposition::where('status', 'pending')->count())],
            ],
        ]);
    }
}
