@php
    $user = auth()->user();
    $activeKey = \App\Support\Module::active();
    $activeModule = $activeKey ? \App\Support\Module::module($activeKey) : null;
    $moduleMenu = $activeKey ? \App\Support\Module::menu($activeKey, $user) : [];
    $moduleGroups = \App\Support\Module::grouped();
    $isOverview = $activeKey === null;
@endphp

<aside id="sidebar"
       x-data="{ moduleOpen: false }"
       :class="sidebarOpen ? 'translate-x-0' : ''"
       class="sidebar-shell fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 -translate-x-full flex-col justify-between border-r border-gray-200 bg-white transition-transform duration-200 lg:translate-x-0">
    <div class="sidebar-scroll flex-1 overflow-y-auto p-3">
        <div class="mb-2 flex items-start justify-between gap-2 border-b border-gray-100 px-2 pb-3 pt-1">
            <div class="flex min-w-0 items-center gap-2.5">
                @php($companyLogo = \App\Models\Setting::get('company_logo'))
                @if($companyLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($companyLogo) }}"
                         alt="{{ config('app.name') }}"
                         class="h-10 w-10 shrink-0 rounded-xl border border-gray-100 bg-white object-contain p-1">
                @else
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-sm font-black text-white">
                        {{ strtoupper(substr(config('app.name'), 0, 1)) }}
                    </span>
                @endif
                <div class="min-w-0">
                    <h1 class="truncate text-sm font-extrabold tracking-tight text-gray-900">
                        {{ config('app.name') }}
                    </h1>
                    <p class="mt-0.5 truncate text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                        {{ $user->role ? __('ui.roles.'.$user->role->name) : '' }}
                    </p>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 lg:hidden" aria-label="{{ __('ui.close_menu') }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Module switcher --}}
        <button type="button"
                @click="moduleOpen = true"
                class="group mb-3 flex w-full items-center gap-3 rounded-2xl border border-gray-200 bg-gradient-to-br from-slate-50 to-white p-2.5 text-left transition hover:border-blue-200 hover:bg-blue-50/40"
                aria-label="Pilih modul ERP">
            @if($activeModule)
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white shadow-sm"
                      style="background-color: {{ $activeModule['color'] ?? '#334155' }}">
                    <x-menu-icon :paths="$activeModule['icon'] ?? []" class="h-5 w-5" />
                </span>
            @else
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </span>
            @endif

            <span class="min-w-0 flex-1">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400">Modul</span>
                <span class="block truncate text-sm font-bold text-gray-800">
                    {{ $activeModule['label'] ?? 'Semua Modul' }}
                </span>
            </span>

            <svg class="h-4 w-4 shrink-0 text-gray-400 transition group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <nav class="space-y-1" @click="if ($event.target.closest('a')) sidebarOpen = false">
            @if($isOverview)
                @if($user->isAdmin())
                    @include('layouts.sidebar.admin')
                @elseif($user->isAtasan())
                    @include('layouts.sidebar.atasan')
                @elseif($user->isKaryawan())
                    @include('layouts.sidebar.karyawan')
                @endif
            @else
                @include('layouts.sidebar.module-menu', ['items' => $moduleMenu, 'moduleKey' => $activeKey])
            @endif
        </nav>
    </div>

    <div class="shrink-0 border-t border-gray-100 p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="group flex w-full items-center gap-3 rounded-xl p-2.5 text-sm font-medium text-red-600 transition-all hover:bg-red-50">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span>{{ __('ui.logout') }}</span>
            </button>
        </form>
    </div>

    {{-- Module drawer (teleported to body to escape sidebar transform) --}}
    <template x-teleport="body">
        <div x-show="moduleOpen"
             x-cloak
             @keydown.escape.window="moduleOpen = false"
             class="fixed inset-0 z-[80]"
             role="dialog"
             aria-modal="true">
            <div x-show="moduleOpen"
                 x-transition.opacity
                 class="absolute inset-0 bg-slate-900/50"
                 @click="moduleOpen = false"></div>

            <div x-show="moduleOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="absolute inset-y-0 left-0 flex w-[22rem] max-w-[92vw] flex-col bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-gray-100 px-4 py-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Navigasi ERP</p>
                        <h2 class="text-lg font-black tracking-tight text-gray-900">Pilih Modul</h2>
                        <p class="mt-0.5 text-xs text-gray-500">Sidebar menyesuaikan modul yang dipilih.</p>
                    </div>
                    <button type="button"
                            @click="moduleOpen = false"
                            class="rounded-xl p-2 text-gray-500 transition hover:bg-gray-100"
                            aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
                    <div>
                        <p class="px-2 pb-2 text-[10px] font-bold uppercase tracking-wider text-gray-400">Ringkasan</p>
                        <a href="{{ route('dashboard') }}"
                           data-no-spa
                           @click="moduleOpen = false; sidebarOpen = false"
                           class="group flex items-start gap-3 rounded-2xl border p-2.5 transition
                                  {{ $isOverview ? 'border-blue-300 bg-blue-50/70' : 'border-gray-100 bg-white hover:border-blue-200 hover:bg-blue-50/30' }}">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-white shadow-sm">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-1.5">
                                    <span class="truncate text-sm font-bold text-gray-800">Semua Modul</span>
                                    @if($isOverview)
                                        <span class="shrink-0 rounded-full bg-emerald-100 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-700">Aktif</span>
                                    @endif
                                </span>
                                <span class="mt-0.5 block text-[11px] leading-snug text-gray-500">Tampilkan seluruh menu sesuai role Anda.</span>
                            </span>
                        </a>
                    </div>

                    @foreach($moduleGroups as $group)
                        <div>
                            <p class="px-2 pb-2 text-[10px] font-bold uppercase tracking-wider text-gray-400">{{ $group['label'] }}</p>
                            <div class="space-y-1.5">
                                @foreach($group['modules'] as $key => $module)
                                    @php($isActive = $key === $activeKey)
                                    <a href="{{ \App\Support\Module::url($key) }}"
                                       data-no-spa
                                       @click="moduleOpen = false; sidebarOpen = false"
                                       class="group flex items-start gap-3 rounded-2xl border p-2.5 transition
                                              {{ $isActive ? 'border-blue-300 bg-blue-50/70' : 'border-gray-100 bg-white hover:border-blue-200 hover:bg-blue-50/30' }}">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white shadow-sm"
                                              style="background-color: {{ $module['color'] ?? '#334155' }}">
                                            <x-menu-icon :paths="$module['icon'] ?? []" class="h-5 w-5" />
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="flex items-center gap-1.5">
                                                <span class="truncate text-sm font-bold text-gray-800">{{ $module['label'] }}</span>
                                                @if($module['available'] ?? false)
                                                    <span class="shrink-0 rounded-full bg-emerald-100 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-700">{{ $module['badge'] ?? 'Aktif' }}</span>
                                                @else
                                                    <span class="shrink-0 rounded-full bg-amber-100 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-amber-700">Roadmap</span>
                                                @endif
                                            </span>
                                            <span class="mt-0.5 block text-[11px] leading-snug text-gray-500">{{ $module['description'] }}</span>
                                        </span>
                                        @if($isActive)
                                            <svg class="mt-1 h-4 w-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        @else
                                            <svg class="mt-1 h-4 w-4 shrink-0 text-gray-300 transition group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 px-4 py-3">
                    <p class="text-[11px] text-gray-400">
                        {{ count(\App\Support\Module::all()) }} modul terdaftar •
                        {{ count(\App\Support\Module::availableKeys()) }} aktif
                    </p>
                </div>
            </div>
        </div>
    </template>
</aside>

<script>
    (() => {
        const key = 'sidebar.scrollTop';
        const sidebar = document.querySelector('.sidebar-scroll');

        if (!sidebar) {
            return;
        }

        const saved = sessionStorage.getItem(key);

        if (saved !== null) {
            sidebar.scrollTop = Number(saved);
        }

        const save = () => sessionStorage.setItem(key, String(sidebar.scrollTop));

        sidebar.addEventListener('scroll', save, { passive: true });
        sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', save));
        window.addEventListener('pagehide', save);
    })();
</script>
