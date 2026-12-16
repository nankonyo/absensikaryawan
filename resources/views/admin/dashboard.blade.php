<x-app-layout>
    <x-slot name="header">Dashboard Semua Modul</x-slot>

    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Dashboard Semua Modul</h2>
            <p class="mt-1 text-sm text-gray-500">Ringkasan metrik lintas modul ERP, HRM, dan General Setting.</p>
        </div>
        <div class="flex gap-3">
            <div class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-right shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Modul Aktif</p>
                <p class="text-2xl font-black text-gray-900">{{ $totalModules }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-right shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Total Data ERP</p>
                <p class="text-2xl font-black text-gray-900">{{ number_format($totalErpData) }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($modules as $module)
            <a href="{{ $module['url'] }}"
               class="group rounded-2xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:bg-blue-50/30">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-white shadow-sm"
                              style="background-color: {{ $module['color'] }}">
                            <x-menu-icon :paths="$module['icon']" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="truncate text-sm font-bold text-gray-900 group-hover:text-blue-700">{{ $module['label'] }}</h3>
                            <p class="mt-0.5 line-clamp-2 text-xs text-gray-500">{{ $module['description'] }}</p>
                        </div>
                    </div>
                    <svg class="h-4 w-4 shrink-0 text-gray-300 transition group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>

                @if(!empty($module['stats']))
                    <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3">
                        @foreach($module['stats'] as $stat)
                            <div class="rounded-xl bg-gray-50 px-3 py-2">
                                <p class="truncate text-[10px] font-semibold uppercase tracking-wide text-gray-400">{{ $stat['label'] }}</p>
                                <p class="mt-0.5 text-lg font-black text-gray-900">{{ number_format($stat['value']) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </a>
        @endforeach
    </div>
</x-app-layout>
