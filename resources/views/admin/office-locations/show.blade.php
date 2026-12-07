<x-app-layout>
    <x-slot name="header">Detail Lokasi Kantor</x-slot>

    <div class="mx-auto max-w-2xl space-y-5">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.office-locations.index') }}" class="rounded-xl border border-slate-200 bg-white p-2 text-slate-500 hover:bg-slate-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">General Setting</p>
                <h1 class="text-xl font-black tracking-tight text-slate-800">Detail Lokasi Kantor</h1>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama</dt>
                    <dd class="mt-0.5 text-lg font-bold text-slate-800">{{ $officeLocation->name }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Latitude</dt>
                    <dd class="mt-0.5 font-mono text-sm text-slate-700">{{ $officeLocation->latitude }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Longitude</dt>
                    <dd class="mt-0.5 font-mono text-sm text-slate-700">{{ $officeLocation->longitude }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Radius</dt>
                    <dd class="mt-0.5 text-sm text-slate-700">{{ number_format($officeLocation->radius) }} meter</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</dt>
                    <dd class="mt-0.5">
                        @if($officeLocation->is_active)
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">Tidak Aktif</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="mt-5 flex justify-end gap-2">
                <a href="{{ route('admin.office-locations.edit', $officeLocation) }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-700">Ubah</a>
            </div>
        </div>
    </div>
</x-app-layout>
