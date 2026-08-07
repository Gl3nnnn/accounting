@props(['tone' => 'sky', 'value' => null])

@php
$styles = [
    'sky' => 'bg-sky-50 text-sky-700 ring-sky-100',
    'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
    'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
    'rose' => 'bg-rose-50 text-rose-700 ring-rose-100',
    'slate' => 'bg-slate-100 text-slate-700 ring-slate-200',
];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-extrabold uppercase tracking-[0.16em] ring-1 ring-inset {{ $styles[$tone] ?? $styles['sky'] }}">
    {{ $value ?? $slot }}
</span>
