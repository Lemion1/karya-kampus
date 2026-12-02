@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white shadow-xs']) }}>
    @isset($header)
        <div class="border-b border-slate-100 px-6 py-4">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-3 rounded-b-2xl">
            {{ $footer }}
        </div>
    @endisset
</div>
