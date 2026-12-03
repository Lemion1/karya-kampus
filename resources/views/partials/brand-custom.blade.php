<a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-slate-900 dark:text-white">
    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-600 text-white shadow-xs">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
        </svg>
    </span>
    <span>KaryaKampus</span>
    <span class="hidden rounded-md bg-emerald-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-emerald-700 sm:inline-block dark:bg-emerald-950/60 dark:text-emerald-300">
        {{ config('campus.short_name', 'UNRI') }}
    </span>
</a>
