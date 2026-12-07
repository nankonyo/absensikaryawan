@extends('internal-app.layouts.app')

@section('title', 'Langkah per Modul')
@section('subtitle', 'Panduan klik aplikasi sesuai role')

@section('body')
    <div class="space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Penjelasan Aplikasi</p>
            <h1 class="text-2xl font-black tracking-tight text-slate-800">Langkah Klik di Aplikasi</h1>
            <p class="mt-1 max-w-3xl text-sm text-slate-500">
                Ikuti urutan ini saat memakai aplikasi. Nama menu dan tombol mengikuti tampilan aktual.
                Kolom <span class="font-semibold">Klik</span> adalah aksi di layar, <span class="font-semibold">Isi/Lakukan</span>
                adalah data yang diisi, dan <span class="font-semibold">Hasil</span> adalah perubahan yang terjadi.
            </p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('guide.index') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Ringkasan & Alur</a>
                <a href="{{ route('guide.mobile') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Aplikasi Mobile</a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Daftar Modul</p>
            <div class="flex flex-wrap gap-2">
                @foreach($guide['modules'] as $key => $entry)
                    <a href="#modul-{{ $key }}" class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                        {{ $entry['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        @foreach($guide['modules'] as $key => $entry)
            <div id="modul-{{ $key }}" class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-black tracking-tight text-slate-800">{{ $entry['label'] }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $entry['description'] }}</p>
                        </div>
                        <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">{{ count($entry['steps']) }} langkah</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table-view">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Menu</th>
                                <th>Peran</th>
                                <th>Klik</th>
                                <th>Isi / Lakukan</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entry['steps'] as $index => $step)
                                <tr>
                                    <td class="font-mono text-xs text-slate-400">{{ $index + 1 }}</td>
                                    <td class="min-w-[150px] text-xs font-semibold text-slate-700">{{ $step['menu'] }}</td>
                                    <td class="min-w-[130px] text-xs text-slate-600">{{ $step['role'] }}</td>
                                    <td class="min-w-[120px] text-xs text-slate-600">{{ $step['click'] }}</td>
                                    <td class="min-w-[220px] text-xs text-slate-600">{{ $step['action'] }}</td>
                                    <td class="min-w-[180px] text-xs text-slate-600">{{ $step['result'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endsection
