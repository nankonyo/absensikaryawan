@props(['paths' => []])

@php($classes = $attributes->get('class') ?? 'h-5 w-5')

<svg {{ $attributes->except('class')->merge(['class' => $classes, 'fill' => 'none', 'stroke' => 'currentColor', 'viewBox' => '0 0 24 24']) }}>
    @foreach((array) $paths as $path)
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"></path>
    @endforeach
</svg>
