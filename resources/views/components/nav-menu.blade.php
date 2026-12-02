@props([
    'color' => 'emerald',
])

<nav {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-4 text-sm font-medium']) }}>
    {{ $slot }}
</nav>
