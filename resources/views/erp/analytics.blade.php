@extends('internal-app.layouts.app')

@section('title', $activeDomain['label'] ?? 'Analitik & Laporan')
@section('subtitle', $module['description'] ?? '')

@section('body')
    <div class="space-y-5">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full opacity-10" style="background-color: {{ $module['color'] ?? '#0f766e' }}"></div>
            <div class="relative flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white shadow-sm" style="background-color: {{ $module['color'] ?? '#0f766e' }}">
                        <x-menu-icon :paths="$module['icon'] ?? []" class="h-7 w-7" />
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-black tracking-tight text-slate-800">{{ $activeDomain['label'] ?? 'Analitik & Laporan' }}</h1>
                            <span class="rounded-full bg-teal-100 px-2.5 py-0.5 text-[11px] font-bold text-teal-700">MVP Aktif</span>
                        </div>
                        <p class="mt-1 max-w-2xl text-sm text-slate-500">{{ $activeDomain['description'] ?? 'Ringkasan lintas modul ERP.' }}</p>
                        <p class="mt-1 text-xs text-slate-400">Total data ERP: <span class="font-bold text-slate-600">{{ number_format($grandTotal) }}</span></p>
                    </div>
                </div>
                @if($activePage)
                    <a href="{{ route('erp.analytics.dashboard') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Semua Domain</a>
                @endif
            </div>
        </div>

        @if($activePage && isset($activeDomain))
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold text-slate-500">Total Data</p>
                    <p class="mt-2 text-2xl font-black text-slate-800">{{ number_format($total ?? 0) }}</p>
                </div>
                @foreach(($statusCounts ?? []) as $status => $count)
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold text-slate-500">{{ ucfirst(str_replace('_', ' ', $status)) }}</p>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        </div>
                        <p class="mt-2 text-2xl font-black text-slate-800">{{ number_format($count) }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($domains as $key => $domain)
                    <a href="{{ route('erp.analytics.page', ['page' => $key]) }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-teal-200 hover:bg-teal-50/30">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold text-slate-800 group-hover:text-teal-700">{{ $domain['label'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $domain['description'] }}</p>
                            </div>
                            <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-600">{{ number_format($domain['total'] ?? 0) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">Modul Sumber Data</h2>
            <p class="text-[11px] text-slate-400">Analitik membaca tabel ERP yang sudah aktif.</p>
            <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['label' => 'Aset', 'url' => url('/asset'), 'color' => '#0891b2'],
                    ['label' => 'Logistik', 'url' => url('/logistics'), 'color' => '#0284c7'],
                    ['label' => 'Persuratan', 'url' => url('/correspondence'), 'color' => '#7c3aed'],
                    ['label' => 'Pengadaan', 'url' => url('/procurement'), 'color' => '#ea580c'],
                    ['label' => 'Keuangan', 'url' => url('/finance'), 'color' => '#16a34a'],
                    ['label' => 'CRM', 'url' => url('/crm'), 'color' => '#db2777'],
                    ['label' => 'Kontrak', 'url' => url('/contract'), 'color' => '#9333ea'],
                    ['label' => 'Helpdesk', 'url' => url('/helpdesk'), 'color' => '#0d9488'],
                ] as $source)
                    <a href="{{ $source['url'] }}" data-no-spa
                       class="flex items-center gap-2 rounded-xl border border-slate-100 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $source['color'] }}"></span>
                        {{ $source['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
