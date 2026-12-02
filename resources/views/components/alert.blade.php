<div {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm '.$colorClasses()]) }} role="alert">
    @isset($title)
        <p class="font-semibold">{{ $title }}</p>
    @endisset
    <div>{{ $slot }}</div>
</div>
