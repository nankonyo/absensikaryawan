@extends('internal-app.layouts.app')

@section('title', $module['label'])
@section('subtitle', $module['description'] ?? '')

@section('body')
    @php($base = 'erp.'.$moduleKey.'.')

    <div class="space-y-5">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full opacity-10" style="background-color: {{ $module['color'] ?? '#334155' }}"></div>
            <div class="relative flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white shadow-sm" style="background-color: {{ $module['color'] ?? '#334155' }}">
                        <x-menu-icon :paths="$module['icon'] ?? []" class="h-7 w-7" />
                    </span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-black tracking-tight text-slate-800">{{ $module['label'] }}</h1>
                            <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">MVP Aktif</span>
                        </div>
                        <p class="mt-1 max-w-2xl text-sm text-slate-500">{{ $module['description'] ?? '' }}</p>
                        <p class="mt-1 text-xs text-slate-400">Prefix URL: <span class="font-mono font-semibold text-slate-600">/{{ $moduleKey }}</span></p>
                    </div>
                </div>
                <div class="rounded-2xl bg-slate-50 px-4 py-3 text-right">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Data</p>
                    <p class="text-3xl font-black text-slate-800">{{ number_format($total) }}</p>
                </div>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($statuses as $status => $label)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                    </div>
                    <p class="mt-2 text-2xl font-black text-slate-800">{{ number_format($statusCounts[$status] ?? 0) }}</p>
                </div>
            @endforeach
        </div>

        @if(!empty($kpis))
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($kpis as $kpi)
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-semibold text-slate-500">{{ $kpi['label'] }}</p>
                        <p class="mt-2 text-xl font-black text-slate-800">{{ $kpi['value'] }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <div>
            <h2 class="mb-2 text-sm font-bold text-slate-700">Halaman Modul</h2>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($pages as $pageKey => $config)
                    <a href="{{ route($base.'index', ['page' => $pageKey]) }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:bg-blue-50/30">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold text-slate-800 group-hover:text-blue-700">{{ $config['title'] ?? \Illuminate\Support\Str::headline($pageKey) }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ ($config['readonly'] ?? false) ? 'Laporan' : 'Kelola data' }}</p>
                            </div>
                            <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-600">{{ number_format($pageCounts[$pageKey] ?? 0) }}</span>
                        </div>
                        <p class="mt-2 flex items-center gap-1 text-[11px] font-semibold text-blue-600 opacity-0 transition group-hover:opacity-100">
                            Buka halaman
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800">Data Terbaru</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="table-view">
                    <thead>
                        <tr><th>Kode</th><th>Judul</th><th>Status</th><th>Dibuat</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recent as $record)
                            <tr>
                                <td class="font-mono text-[11px] text-slate-500">{{ $record->code }}</td>
                                <td>{{ \Illuminate\Support\Str::limit((string) $record->{$titleColumn}, 60) }}</td>
                                <td><x-erp.status :status="$record->status" :label="$statuses[$record->status] ?? $record->status" /></td>
                                <td class="text-xs text-slate-400">{{ optional($record->created_at)->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-sm text-slate-400">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
