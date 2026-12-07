@extends('internal-app.layouts.app')

@section('title', 'Master Aset')
@section('subtitle', $module['label'].' — Master Aset')

@section('body')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-white" style="background-color: {{ $module['color'] ?? '#334155' }}">
                    <x-menu-icon :paths="$module['icon'] ?? []" class="h-6 w-6" />
                </span>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $module['label'] }}</p>
                    <h1 class="text-xl font-black tracking-tight text-slate-800">Master Aset</h1>
                    <p class="mt-0.5 text-xs text-slate-500">Kategori dan lokasi aset.</p>
                </div>
            </div>
            <a href="{{ route('erp.asset.dashboard') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Dashboard</a>
        </div>

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-800">Kategori Aset</h2>
                <form method="POST" action="{{ route('erp.asset.master.category.store') }}" class="mt-3 grid gap-2 sm:grid-cols-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama kategori" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <select name="type" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="hardware">Hardware</option>
                        <option value="software">Software</option>
                        <option value="network">Jaringan</option>
                        <option value="furniture">Furniture</option>
                        <option value="other">Lainnya</option>
                    </select>
                    <input type="text" name="description" placeholder="Deskripsi (opsional)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm sm:col-span-2">
                    <button type="submit" class="rounded-xl bg-blue-600 px-3 py-2 text-xs font-bold text-white sm:col-span-2">Tambah Kategori</button>
                </form>

                <div class="mt-4 space-y-2">
                    @forelse($categories as $category)
                        <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">{{ $category->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ ucfirst($category->type) }}{{ $category->description ? ' • '.$category->description : '' }}</p>
                            </div>
                            <form method="POST" action="{{ route('erp.asset.master.category.destroy', $category->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg p-1.5 text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-400">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-800">Lokasi Aset</h2>
                <form method="POST" action="{{ route('erp.asset.master.location.store') }}" class="mt-3 grid gap-2 sm:grid-cols-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama lokasi" required class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <select name="type" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="office">Kantor</option>
                        <option value="warehouse">Gudang</option>
                        <option value="branch">Cabang</option>
                        <option value="client_site">Lokasi Klien</option>
                    </select>
                    <input type="text" name="address" placeholder="Alamat (opsional)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <input type="text" name="city" placeholder="Kota (opsional)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    <button type="submit" class="rounded-xl bg-blue-600 px-3 py-2 text-xs font-bold text-white sm:col-span-2">Tambah Lokasi</button>
                </form>

                <div class="mt-4 space-y-2">
                    @forelse($locations as $location)
                        <div class="flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">{{ $location->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ ucfirst(str_replace('_', ' ', $location->type)) }}{{ $location->city ? ' • '.$location->city : '' }}</p>
                            </div>
                            <form method="POST" action="{{ route('erp.asset.master.location.destroy', $location->id) }}" onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg p-1.5 text-rose-600 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-400">Belum ada lokasi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
