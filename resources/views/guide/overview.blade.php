@extends('internal-app.layouts.app')

@section('title', 'Penjelasan Aplikasi')
@section('subtitle', 'Alur kerja, approval, role, dan langkah penggunaan')

@section('body')
    <div class="space-y-5">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="absolute -right-10 -top-10 h-44 w-44 rounded-full opacity-10" style="background-color: {{ $module['color'] ?? '#0284c7' }}"></div>
            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white shadow-sm" style="background-color: {{ $module['color'] ?? '#0284c7' }}">
                        <x-menu-icon :paths="$module['icon'] ?? []" class="h-7 w-7" />
                    </span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Panduan Resmi</p>
                        <h1 class="text-2xl font-black tracking-tight text-slate-800">Penjelasan Aplikasi</h1>
                        <p class="mt-1 max-w-3xl text-sm text-slate-500">
                            Panduan ini menjelaskan cara kerja aplikasi dari dashboard sampai akhir, alur verifikasi/approval,
                            role yang terlibat, langkah klik di aplikasi, dan panduan aplikasi mobile.
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('guide.steps') }}" class="rounded-xl bg-blue-600 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700">Langkah per Modul</a>
                    <a href="{{ route('guide.mobile') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Aplikasi Mobile</a>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">Cara Kerja Aplikasi: dari Dashboard sampai Akhir</h2>
            <p class="mt-0.5 text-xs text-slate-500">Ikuti urutan ini saat memakai aplikasi. Nama menu dan tombol mengikuti tampilan aktual.</p>

            <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @foreach($guide['flow'] as $index => $step)
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-xs font-black text-white">{{ $index + 1 }}</span>
                            <p class="text-sm font-bold text-slate-800">{{ $step['title'] }}</p>
                        </div>
                        <p class="mt-2 text-[11px] font-semibold uppercase tracking-wide text-blue-600">{{ $step['actor'] }}</p>
                        <p class="mt-1 text-xs text-slate-600"><span class="font-semibold">Lakukan:</span> {{ $step['action'] }}</p>
                        <p class="mt-1 text-xs text-slate-500"><span class="font-semibold">Hasil:</span> {{ $step['result'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">Diagram Alur Verifikasi / Approval</h2>
            <p class="mt-0.5 text-xs text-slate-500">Dari data dibuat sampai diputuskan dan ditindaklanjuti.</p>
            <div class="mt-4 overflow-x-auto">
                <svg viewBox="0 0 1040 200" class="min-w-[760px] w-full" role="img" aria-label="Diagram alur approval">
                    <defs>
                        <marker id="arrow1" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto">
                            <path d="M0,0 L6,3 L0,6 Z" fill="#64748b"></path>
                        </marker>
                    </defs>
                    @php
                        $boxes = [
                            ['x' => 20, 'label' => 'Dashboard', 'sub' => 'Pilih modul', 'color' => '#0284c7'],
                            ['x' => 190, 'label' => 'Buat Data', 'sub' => 'Draft / submitted', 'color' => '#2563eb'],
                            ['x' => 360, 'label' => 'Notifikasi Pusher', 'sub' => 'Admin / Direksi', 'color' => '#7c3aed'],
                            ['x' => 530, 'label' => 'Inbox Approval', 'sub' => 'Periksa detail', 'color' => '#ca8a04'],
                            ['x' => 700, 'label' => 'Keputusan', 'sub' => 'Approve / Reject', 'color' => '#16a34a'],
                            ['x' => 870, 'label' => 'Tindak Lanjut', 'sub' => 'Modul berikutnya', 'color' => '#0d9488'],
                        ];
                    @endphp
                    @foreach($boxes as $box)
                        <rect x="{{ $box['x'] }}" y="55" width="150" height="78" rx="14" fill="#fff" stroke="{{ $box['color'] }}" stroke-width="2"></rect>
                        <rect x="{{ $box['x'] }}" y="55" width="150" height="78" rx="14" fill="{{ $box['color'] }}" opacity="0.06"></rect>
                        <text x="{{ $box['x'] + 75 }}" y="88" text-anchor="middle" font-size="13" font-weight="700" fill="#1e293b">{{ $box['label'] }}</text>
                        <text x="{{ $box['x'] + 75 }}" y="108" text-anchor="middle" font-size="10" fill="#64748b">{{ $box['sub'] }}</text>
                        @if($box['x'] < 870)
                            <line x1="{{ $box['x'] + 152 }}" y1="94" x2="{{ $box['x'] + 168 }}" y2="94" stroke="#64748b" stroke-width="2" marker-end="url(#arrow1)"></line>
                        @endif
                    @endforeach
                    <text x="20" y="170" font-size="10" fill="#94a3b8">Setiap perubahan status tercatat di audit log dan pembuat menerima notifikasi balik.</text>
                </svg>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">Diagram Integrasi Antar Modul</h2>
            <p class="mt-0.5 text-xs text-slate-500">Data mengalir dari komersial sampai keuangan dan laporan.</p>
            <div class="mt-4 overflow-x-auto">
                <svg viewBox="0 0 1040 210" class="min-w-[820px] w-full" role="img" aria-label="Diagram integrasi modul ERP">
                    <defs>
                        <marker id="arrow2" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto">
                            <path d="M0,0 L6,3 L0,6 Z" fill="#94a3b8"></path>
                        </marker>
                    </defs>
                    @php
                        $integration = [
                            ['x' => 20, 'y' => 20, 'label' => 'CRM', 'sub' => 'Klien / lead', 'color' => '#db2777'],
                            ['x' => 200, 'y' => 20, 'label' => 'Kontrak', 'sub' => 'Milestone', 'color' => '#9333ea'],
                            ['x' => 380, 'y' => 20, 'label' => 'Project', 'sub' => 'Eksekusi', 'color' => '#2563eb'],
                            ['x' => 560, 'y' => 20, 'label' => 'Logistik', 'sub' => 'Surat jalan / BAST', 'color' => '#0284c7'],
                            ['x' => 740, 'y' => 20, 'label' => 'Aset', 'sub' => 'Di klien', 'color' => '#0891b2'],
                            ['x' => 920, 'y' => 20, 'label' => 'Keuangan', 'sub' => 'Invoice / AR', 'color' => '#16a34a'],
                            ['x' => 200, 'y' => 120, 'label' => 'HRM', 'sub' => 'Cuti / presensi', 'color' => '#e11d48'],
                            ['x' => 380, 'y' => 120, 'label' => 'Resource', 'sub' => 'Timesheet', 'color' => '#4f46e5'],
                            ['x' => 560, 'y' => 120, 'label' => 'Payroll', 'sub' => 'Gaji / klaim', 'color' => '#ca8a04'],
                            ['x' => 740, 'y' => 120, 'label' => 'Helpdesk', 'sub' => 'Tiket / SLA', 'color' => '#0d9488'],
                            ['x' => 920, 'y' => 120, 'label' => 'Analitik', 'sub' => 'Laporan', 'color' => '#0f766e'],
                        ];
                    @endphp
                    @foreach($integration as $box)
                        <rect x="{{ $box['x'] }}" y="{{ $box['y'] }}" width="150" height="64" rx="12" fill="#fff" stroke="{{ $box['color'] }}" stroke-width="2"></rect>
                        <rect x="{{ $box['x'] }}" y="{{ $box['y'] }}" width="150" height="64" rx="12" fill="{{ $box['color'] }}" opacity="0.06"></rect>
                        <text x="{{ $box['x'] + 75 }}" y="{{ $box['y'] + 27 }}" text-anchor="middle" font-size="13" font-weight="700" fill="#1e293b">{{ $box['label'] }}</text>
                        <text x="{{ $box['x'] + 75 }}" y="{{ $box['y'] + 46 }}" text-anchor="middle" font-size="10" fill="#64748b">{{ $box['sub'] }}</text>
                    @endforeach
                    @foreach([20, 200, 380, 560, 740] as $x)
                        <line x1="{{ $x + 152 }}" y1="52" x2="{{ $x + 176 }}" y2="52" stroke="#94a3b8" stroke-width="2" marker-end="url(#arrow2)"></line>
                    @endforeach
                    <line x1="275" y1="86" x2="275" y2="118" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4"></line>
                    <line x1="455" y1="86" x2="455" y2="118" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4"></line>
                    <line x1="635" y1="84" x2="635" y2="118" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4"></line>
                    <line x1="815" y1="84" x2="815" y2="118" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4"></line>
                    <line x1="995" y1="84" x2="995" y2="118" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4"></line>
                    <line x1="815" y1="152" x2="918" y2="152" stroke="#94a3b8" stroke-width="2" marker-end="url(#arrow2)"></line>
                </svg>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">Role & Tanggung Jawab</h2>
            <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($guide['roles'] as $role => $description)
                    <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                        <p class="text-xs font-bold text-slate-800">{{ $role }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
