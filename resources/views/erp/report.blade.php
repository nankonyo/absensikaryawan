@extends('internal-app.layouts.app')

@section('title', $pageConfig['title'])
@section('subtitle', $module['label'].' — Laporan')

@section('body')
    @php($base = 'erp.'.$moduleKey.'.')

    <div class="space-y-5">
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $module['label'] }}</p>
                <h1 class="text-xl font-black tracking-tight text-slate-800">{{ $pageConfig['title'] }}</h1>
                <p class="mt-0.5 text-xs text-slate-500">Ringkasan seluruh data modul {{ $module['label'] }}.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route($base.'dashboard') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Dashboard</a>
                <a href="{{ route($base.'export', ['page' => $page]) }}" class="rounded-xl bg-slate-800 px-3 py-2 text-xs font-bold text-white hover:bg-slate-900">Export</a>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($statuses as $status => $label)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-black text-slate-800">{{ number_format($statusCounts[$status] ?? 0) }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-800">Rekap per Halaman</h2>
                <div class="mt-3 space-y-2">
                    @foreach($pages as $pageKey => $config)
                        @continue($pageKey === $page)
                        <a href="{{ route($base.'index', ['page' => $pageKey]) }}" class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2 text-sm hover:bg-slate-50">
                            <span class="text-slate-600">{{ $config['title'] ?? \Illuminate\Support\Str::headline($pageKey) }}</span>
                            <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600">{{ number_format($kindCounts[$pageKey] ?? 0) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-800">Data Terbaru</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="table-view">
                        <thead><tr><th>Kode</th><th>Judul</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recent as $record)
                                <tr>
                                    <td class="font-mono text-[11px] text-slate-500">{{ $record->code }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit((string) $record->{$titleColumn}, 48) }}</td>
                                    <td><x-erp.status :status="$record->status" :label="$statuses[$record->status] ?? $record->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-8 text-center text-sm text-slate-400">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
