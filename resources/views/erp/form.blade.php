@extends('internal-app.layouts.app')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$pageConfig['singular'])
@section('subtitle', $module['label'].' — '.$pageConfig['title'])

@section('body')
    @php
        $base = 'erp.'.$moduleKey.'.';
        $action = $record
            ? route($base.'update', ['page' => $page, 'id' => $record->id])
            : route($base.'store', ['page' => $page]);
    @endphp

    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex items-center gap-3">
            <a href="{{ $record ? route($base.'show', ['page' => $page, 'id' => $record->id]) : route($base.'index', ['page' => $page]) }}"
               class="rounded-xl border border-slate-200 bg-white p-2 text-slate-500 hover:bg-slate-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $module['label'] }}</p>
                <h1 class="text-xl font-black tracking-tight text-slate-800">{{ $record ? 'Ubah' : 'Tambah' }} {{ $pageConfig['singular'] }}</h1>
            </div>
        </div>

        <form method="POST" action="{{ $action }}" class="space-y-5">
            @csrf
            @if($record)
                @method('PUT')
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach($fields as $name => $field)
                        <x-erp.field :name="$name" :field="$field" :value="$record?->{$name}" />
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ $record ? route($base.'show', ['page' => $page, 'id' => $record->id]) : route($base.'index', ['page' => $page]) }}"
                   class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection
