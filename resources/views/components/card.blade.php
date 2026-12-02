@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200/80 bg-white shadow-xs transition-colors dark:border-slate-800 dark:bg-slate-900']) }}>
    @isset($header)
        <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-800">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="rounded-b-xl border-t border-slate-100 bg-slate-50/70 px-6 py-3 dark:border-slate-800 dark:bg-slate-800/40">
            {{ $footer }}
        </div>
    @endisset
</div>
