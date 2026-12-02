@aware(['color' => 'indigo'])

@props([
    'href' => '#',
    'active' => false,
])

@php
    $activeClass = match ($color) {
        'emerald' => 'text-emerald-700 font-semibold',
        'violet' => 'text-violet-700 font-semibold',
        default => 'text-indigo-600 font-semibold',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->class([
    'transition-colors hover:text-indigo-600',
    $activeClass => $active,
    'text-slate-600' => ! $active,
]) }}>
    {{ $slot }}
</a>
