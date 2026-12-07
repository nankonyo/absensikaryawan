@extends('internal-app.layouts.app')

@section('title', 'Aplikasi Mobile')
@section('subtitle', 'Panduan penggunaan mobile_app')

@section('body')
    <div class="space-y-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Penjelasan Aplikasi</p>
            <h1 class="text-2xl font-black tracking-tight text-slate-800">Panduan Aplikasi Mobile</h1>
            <p class="mt-1 max-w-3xl text-sm text-slate-500">
                Aplikasi mobile (Expo) dipakai untuk operasional lapangan: presensi dengan GPS + face recognition,
                approval cuti, melihat tim, project/Kanban/Gantt, aktivitas, konten, dan laporan.
                Modul ERP baru (asset, logistik, keuangan, dsb.) dan Penjelasan Aplikasi dapat dibuka secara native
                dari <span class="font-semibold">Lainnya → Modul ERP</span> tanpa WebView.
            </p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('guide.index') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Ringkasan & Alur</a>
                <a href="{{ route('guide.steps') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Langkah per Modul</a>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-800">Presensi</p>
                <p class="mt-1 text-[11px] text-slate-500">Check In/Out dengan GPS, kamera, dan face recognition.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-800">Approval</p>
                <p class="mt-1 text-[11px] text-slate-500">Setujui/tolak cuti dan verifikasi presensi tim.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-800">Project</p>
                <p class="mt-1 text-[11px] text-slate-500">Project, Kanban, Gantt, aktivitas, dan konten.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold text-slate-800">Profil</p>
                <p class="mt-1 text-[11px] text-slate-500">Ubah profil, foto, dan password.</p>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-5">
                <h2 class="text-lg font-black tracking-tight text-slate-800">Langkah Penggunaan Mobile</h2>
                <p class="mt-0.5 text-xs text-slate-500">Ikuti urutan dari login sampai selesai.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table-view">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Layar</th>
                            <th>Peran</th>
                            <th>Aksi</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($guide['mobile'] as $index => $step)
                            <tr>
                                <td class="font-mono text-xs text-slate-400">{{ $index + 1 }}</td>
                                <td class="text-xs font-semibold text-slate-700">{{ $step['screen'] }}</td>
                                <td class="text-xs text-slate-600">{{ $step['role'] }}</td>
                                <td class="text-xs text-slate-600">{{ $step['action'] }}</td>
                                <td class="text-xs text-slate-600">{{ $step['result'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm font-bold text-amber-800">Catatan Mobile</p>
            <p class="mt-1 text-xs text-amber-700">
                Pastikan izin lokasi dan kamera aktif. Jika berada di luar radius kantor, pilih alasan kehadiran yang sesuai.
                Notifikasi approval realtime (Pusher) tampil di aplikasi web. Bagian absensi mobile tidak diubah
                agar aplikasi yang sedang dipakai tetap stabil.
            </p>
        </div>
    </div>
@endsection
