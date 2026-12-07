@php
    $sectionClass = 'px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-gray-400';
    $currentPath = trim(request()->path(), '/');
@endphp

@foreach($items as $item)
    @if(($item['type'] ?? 'link') === 'section')
        <div class="{{ $sectionClass }}">{{ isset($item['label_key']) ? __($item['label_key']) : $item['label'] }}</div>
        @continue
    @endif

    @php
        if (isset($item['route'])) {
            $href = route($item['route']);
        } else {
            $href = \App\Support\Module::url($moduleKey, (string) ($item['path'] ?? ''));
        }

        $isActive = false;

        if (!empty($item['active'])) {
            $isActive = request()->routeIs(...$item['active']);
        }

        if (! $isActive && ! isset($item['route'])) {
            $target = trim(parse_url($href, PHP_URL_PATH) ?? '', '/');
            $isActive = $currentPath === $target
                || ($target !== $moduleKey && str_starts_with($currentPath, $target.'/'));
        }
    @endphp

    <x-nav-link :href="$href" :active="$isActive">
        @if(!empty($item['icon']))
            <x-menu-icon :paths="$item['icon']" />
        @else
            <span class="h-1.5 w-1.5 rounded-full bg-gray-300"></span>
        @endif
        <span>{{ isset($item['label_key']) ? __($item['label_key']) : $item['label'] }}</span>
    </x-nav-link>
@endforeach
