@aware(['color' => 'emerald'])

@props([
    'href' => '#',
    'active' => false,
])

@php
    $activeClass = match ($color) {
        'emerald' => 'text-emerald-700 font-semibold dark:text-emerald-400',
        'teal' => 'text-teal-700 font-semibold dark:text-teal-400',
        default => 'text-emerald-700 font-semibold dark:text-emerald-400',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->class([
    'transition-colors hover:text-emerald-600 dark:hover:text-emerald-400',
    $activeClass => $active,
    'text-slate-600 dark:text-slate-300' => ! $active,
]) }}>
    {{ $slot }}
</a>
