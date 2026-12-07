@props(['name', 'field', 'value' => null])

@php
    $type = $field['type'] ?? 'text';
    $old = old($name, $value);
    $required = (bool) ($field['required'] ?? false);
    $id = 'field-'.$name;
@endphp

<div class="{{ ($field['wide'] ?? false) ? 'sm:col-span-2' : '' }}">
    <label for="{{ $id }}" class="mb-1 block text-sm font-semibold text-slate-700">
        {{ $field['label'] ?? $name }}
        @if($required)<span class="text-rose-500">*</span>@endif
    </label>

    @if($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 3 }}"
                  class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100"
                  @if($required) required @endif>{{ $old }}</textarea>
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}"
                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100"
                @if($required) required @endif>
            <option value="">— Pilih —</option>
            @foreach(($field['options'] ?? []) as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $old === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @elseif($type === 'checkbox')
        <label class="mt-1 inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm">
            <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked((bool) $old)
                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <span>{{ $field['checkbox_label'] ?? 'Ya' }}</span>
        </label>
    @elseif($type === 'file')
        <input type="file" id="{{ $id }}" name="{{ $name }}"
               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-600">
        @if($value)
            <p class="mt-1 text-xs text-slate-400">File sekarang: <span class="font-mono">{{ $value }}</span></p>
        @endif
    @else
        <input type="{{ $type === 'currency' ? 'number' : $type }}"
               @if($type === 'currency') step="0.01" @endif
               id="{{ $id }}" name="{{ $name }}" value="{{ $old }}"
               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100"
               @if($required) required @endif>
    @endif

    @error($name)
        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>
