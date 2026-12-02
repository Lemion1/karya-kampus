@props([
    'color' => 'indigo',
])

@php
    $palette = match ($color) {
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
        'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
        'slate' => 'bg-slate-100 text-slate-700 border-slate-200',
        default => 'bg-indigo-50 text-indigo-700 border-indigo-200',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold '.$palette]) }}>
    {{ $slot }}
</span>
