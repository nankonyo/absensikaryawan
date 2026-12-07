@extends('internal-app.layouts.app')

@section('title', $record->{$titleColumn})
@section('subtitle', $module['label'].' — '.$pageConfig['title'])

@section('body')
    @php($base = 'erp.'.$moduleKey.'.')

    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white"
                      style="background-color: {{ $module['color'] ?? '#334155' }}">
                    <x-menu-icon :paths="$module['icon'] ?? []" class="h-6 w-6" />
                </span>
                <div class="min-w-0">
                    <p class="font-mono text-[11px] text-slate-400">{{ $record->code }}</p>
                    <h1 class="truncate text-xl font-black tracking-tight text-slate-800">{{ $record->{$titleColumn} }}</h1>
                    <div class="mt-1 flex items-center gap-2 text-xs text-slate-500">
                        <x-erp.status :status="$record->status" :label="$statuses[$record->status] ?? $record->status" />
                        <span>•</span>
                        <span>{{ $pageConfig['title'] }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route($base.'index', ['page' => $page]) }}"
                   class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Kembali</a>
                @unless($isReadonly)
                    <a href="{{ route($base.'edit', ['page' => $page, 'id' => $record->id]) }}"
                       class="rounded-xl bg-blue-600 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700">Ubah</a>
                    <form method="POST" action="{{ route($base.'destroy', ['page' => $page, 'id' => $record->id]) }}"
                          onsubmit="return confirm('Hapus {{ $pageConfig['singular'] }} ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-100">Hapus</button>
                    </form>
                @endunless
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kode</dt>
                    <dd class="mt-0.5 font-mono text-sm text-slate-700">{{ $record->code }}</dd>
                </div>

                @foreach($fields as $name => $field)
                    <div class="{{ ($field['type'] ?? 'text') === 'textarea' ? 'sm:col-span-2' : '' }}">
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $field['label'] ?? $name }}</dt>
                        <dd class="mt-0.5 whitespace-pre-line text-sm text-slate-700">
                            @if($name === 'status')
                                <x-erp.status :status="$record->status" :label="$statuses[$record->status] ?? $record->status" />
                            @elseif(($field['type'] ?? 'text') === 'select')
                                {{ $field['options'][$record->{$name}] ?? ($record->{$name} ?: '-') }}
                            @elseif(($field['type'] ?? 'text') === 'currency')
                                {{ $record->{$name} !== null ? 'Rp '.number_format((float) $record->{$name}, 0, ',', '.') : '-' }}
                            @elseif(($field['type'] ?? 'text') === 'date')
                                {{ $record->{$name} ? \Illuminate\Support\Carbon::parse($record->{$name})->format('d/m/Y') : '-' }}
                            @elseif(($field['type'] ?? 'text') === 'checkbox')
                                {{ $record->{$name} ? 'Ya' : 'Tidak' }}
                            @elseif(($field['type'] ?? 'text') === 'file')
                                @if($record->{$name})
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($record->{$name}) }}" target="_blank" class="font-semibold text-blue-600">Lihat file</a>
                                @else
                                    -
                                @endif
                            @else
                                {{ $record->{$name} ?: '-' }}
                            @endif
                        </dd>
                    </div>
                @endforeach

                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dibuat</dt>
                    <dd class="mt-0.5 text-sm text-slate-700">{{ optional($record->created_at)->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Terakhir diubah</dt>
                    <dd class="mt-0.5 text-sm text-slate-700">{{ optional($record->updated_at)->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
