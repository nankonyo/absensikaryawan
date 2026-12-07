@php($credential = $credential ?? null)
<div data-credential-item class="rounded-xl border border-slate-200 bg-white p-3">
    <div class="mb-2 flex items-center justify-between gap-2">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kredensial</p>
        <button type="button" onclick="this.closest('[data-credential-item]').remove()" class="flex h-6 w-6 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-500">
            <i class="fa-solid fa-trash text-[10px]"></i>
        </button>
    </div>
    <div class="grid gap-2 sm:grid-cols-2">
        <input type="hidden" data-cred="id" value="{{ $credential->id ?? '' }}">
        <input data-cred="url" value="{{ $credential->url ?? '' }}" placeholder="URL (https://...)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm sm:col-span-2">
        <input data-cred="name" value="{{ $credential->name ?? '' }}" placeholder="Nama akun" class="rounded-xl border border-slate-200 px-3 py-2 text-sm sm:col-span-2">
        <textarea data-cred="description" rows="2" placeholder="Keterangan akun" class="rounded-xl border border-slate-200 px-3 py-2 text-sm sm:col-span-2">{{ $credential->description ?? '' }}</textarea>
        <input data-cred="username" value="{{ $credential->username ?? '' }}" placeholder="Username" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
        <input data-cred="password" value="{{ $credential->password ?? '' }}" placeholder="Password" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
        <input data-cred="phone" value="{{ $credential->phone ?? '' }}" placeholder="No HP" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
        <input data-cred="email" type="email" value="{{ $credential->email ?? '' }}" placeholder="Email" class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
    </div>
</div>
