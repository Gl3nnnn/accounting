@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null, 'rows' => null, 'options' => null, 'checked' => false, 'placeholder' => null, 'min' => null, 'max' => null, 'step' => null, 'maxlength' => null, 'id' => null])

@php
    $fieldId = $id ?? $name;
    $inputClass = 'w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm shadow-sky-950/[0.02] outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20';
@endphp

<div>
    @if ($label)
        <label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-semibold text-slate-700">
            {{ $label }}@if ($required)<span class="ml-1 text-rose-500">*</span>@endif
        </label>
    @endif

    @switch($type)
        @case('textarea')
            <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" placeholder="{{ $placeholder }}" class="{{ $inputClass }}" {{ $required ? 'required' : '' }}>{{ $value }}</textarea>
            @break
        @case('checkbox')
            <label class="flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-700 shadow-sm shadow-sky-950/[0.02]">
                <input id="{{ $fieldId }}" name="{{ $name }}" type="checkbox" value="Y" {{ $checked ? 'checked' : '' }} class="h-4 w-4 rounded border-sky-300 text-sky-600 focus:ring-sky-500">
                <span>{{ $label }}</span>
            </label>
            @break
        @case('select')
            <select id="{{ $fieldId }}" name="{{ $name }}" class="{{ $inputClass }}" {{ $required ? 'required' : '' }}>
                {{ $slot }}
            </select>
            @break
        @default
            <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" placeholder="{{ $placeholder }}" class="{{ $inputClass }}" {{ $required ? 'required' : '' }} @if($min !== null) min="{{ $min }}" @endif @if($max !== null) max="{{ $max }}" @endif @if($step !== null) step="{{ $step }}" @endif @if($maxlength !== null) maxlength="{{ $maxlength }}" @endif>
    @endswitch

    @if ($help)
        <p class="mt-1.5 text-xs leading-5 text-slate-500">{{ $help }}</p>
    @endif
</div>
