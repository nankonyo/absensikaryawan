<x-app-layout>
    <x-slot name="header">Ubah Lokasi Kantor</x-slot>

    <div class="mx-auto max-w-2xl space-y-5">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.office-locations.index') }}" class="rounded-xl border border-slate-200 bg-white p-2 text-slate-500 hover:bg-slate-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">General Setting</p>
                <h1 class="text-xl font-black tracking-tight text-slate-800">Ubah Lokasi Kantor</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.office-locations.update', $officeLocation) }}"
              class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Nama Lokasi <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $officeLocation->name) }}" required
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Latitude <span class="text-rose-500">*</span></label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude', $officeLocation->latitude) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('latitude')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Longitude <span class="text-rose-500">*</span></label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude', $officeLocation->longitude) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('longitude')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Radius (meter) <span class="text-rose-500">*</span></label>
                    <input type="number" name="radius" value="{{ old('radius', $officeLocation->radius) }}" min="1" required
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('radius')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Status <span class="text-rose-500">*</span></label>
                    <select name="is_active" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <option value="1" @selected((string) old('is_active', $officeLocation->is_active ? 1 : 0) === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', $officeLocation->is_active ? 1 : 0) === '0')>Tidak Aktif</option>
                    </select>
                    @error('is_active')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <a href="{{ route('admin.office-locations.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
