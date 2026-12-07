@extends('internal-app.layouts.app')

@section('title', $pageConfig['title'])
@section('subtitle', $module['label'].' — '.$pageConfig['title'])

@section('body')
    @php
        $tableFields = collect($fields)->filter(fn ($field) => $field['table'] ?? false);
        $base = 'erp.'.$moduleKey.'.';
    @endphp

    <div class="space-y-5">
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-white"
                      style="background-color: {{ $module['color'] ?? '#334155' }}">
                    <x-menu-icon :paths="$module['icon'] ?? []" class="h-6 w-6" />
                </span>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $module['label'] }}</p>
                    <h1 class="text-xl font-black tracking-tight text-slate-800">{{ $pageConfig['title'] }}</h1>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $module['description'] ?? '' }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route($base.'dashboard') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route($base.'export', ['page' => $page]) }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 12V4m0 8l-3-3m3 3l3-3"></path></svg>
                    Export
                </a>
                @unless($isReadonly)
                    <a href="{{ route($base.'create', ['page' => $page]) }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-3 py-2 text-xs font-bold text-white shadow-sm hover:bg-blue-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah {{ $pageConfig['singular'] }}
                    </a>
                @endunless
            </div>
        </div>

        <form method="GET" class="flex flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau {{ strtolower($pageConfig['singular']) }}…"
                       class="w-full rounded-xl border border-slate-200 py-2 pl-9 pr-3 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>
            <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                <option value="">Semua status</option>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="per_page" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                @foreach([10, 15, 25, 50, 100] as $size)
                    <option value="{{ $size }}" @selected((int) request('per_page', 10) === $size)>{{ $size }} / hal</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="table-view">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            @foreach($tableFields as $fieldName => $field)
                                <th>{{ $field['label'] ?? $fieldName }}</th>
                            @endforeach
                            <th>Dibuat</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td class="whitespace-nowrap font-mono text-[11px] text-slate-500">{{ $record->code }}</td>
                                @foreach($tableFields as $fieldName => $field)
                                    <td class="whitespace-nowrap">
                                        @if($fieldName === 'status')
                                            <x-erp.status :status="$record->status" :label="$statuses[$record->status] ?? $record->status" />
                                        @elseif(($field['type'] ?? 'text') === 'select')
                                            {{ $field['options'][$record->{$fieldName}] ?? ($record->{$fieldName} ?: '-') }}
                                        @elseif(($field['type'] ?? 'text') === 'currency')
                                            {{ $record->{$fieldName} !== null ? number_format((float) $record->{$fieldName}, 0, ',', '.') : '-' }}
                                        @elseif(($field['type'] ?? 'text') === 'date')
                                            {{ $record->{$fieldName} ? \Illuminate\Support\Carbon::parse($record->{$fieldName})->format('d/m/Y') : '-' }}
                                        @elseif(($field['type'] ?? 'text') === 'checkbox')
                                            {{ $record->{$fieldName} ? 'Ya' : 'Tidak' }}
                                        @else
                                            {{ \Illuminate\Support\Str::limit((string) $record->{$fieldName}, 48) ?: '-' }}
                                        @endif
                                    </td>
                                @endforeach
                                <td class="whitespace-nowrap text-xs text-slate-400">{{ optional($record->created_at)->format('d/m/Y H:i') }}</td>
                                <td class="whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route($base.'show', ['page' => $page, 'id' => $record->id]) }}"
                                           class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100" title="Lihat">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                        @unless($isReadonly)
                                            <a href="{{ route($base.'edit', ['page' => $page, 'id' => $record->id]) }}"
                                               class="rounded-lg p-1.5 text-blue-600 hover:bg-blue-50" title="Ubah">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form method="POST" action="{{ route($base.'destroy', ['page' => $page, 'id' => $record->id]) }}"
                                                  onsubmit="return confirm('Hapus {{ $pageConfig['singular'] }} ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg p-1.5 text-rose-600 hover:bg-rose-50" title="Hapus">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $tableFields->count() + 3 }}" class="py-10 text-center text-sm text-slate-400">
                                    Belum ada data {{ strtolower($pageConfig['title']) }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($records->hasPages())
                <div class="border-t border-slate-100 p-3">{{ $records->links() }}</div>
            @endif
        </div>
    </div>
@endsection
