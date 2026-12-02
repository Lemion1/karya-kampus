@php
    $categoryTint = match ($publication->category) {
        \App\Enums\PublicationCategory::CatatanKuliah => 'from-emerald-50 to-teal-50 dark:from-emerald-950/60 dark:to-slate-900',
        \App\Enums\PublicationCategory::ModulPraktikum => 'from-slate-100 to-emerald-50/70 dark:from-slate-800 dark:to-emerald-950/40',
        \App\Enums\PublicationCategory::JurnalRingkas => 'from-amber-50/70 to-slate-50 dark:from-amber-950/30 dark:to-slate-900',
        \App\Enums\PublicationCategory::KaryaMahasiswa => 'from-teal-50 to-slate-100 dark:from-teal-950/40 dark:to-slate-900',
    };
    $excerpt = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags(\Illuminate\Support\Str::markdown($publication->body)), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 105);
@endphp

<article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-xs transition hover:border-emerald-300 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-700/70">
    <a href="{{ route('publications.show', $publication) }}" class="relative block aspect-[16/9] overflow-hidden bg-slate-100 dark:bg-slate-800">
        @if ($publication->cover_path)
            <img src="{{ Storage::disk('public')->url($publication->cover_path) }}" alt="{{ $publication->title }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
        @else
            <div class="flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $categoryTint }} p-4">
                <span class="inline-flex w-fit items-center rounded-md bg-white/80 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-700 backdrop-blur-xs dark:bg-slate-900/70 dark:text-slate-200">
                    {{ $publication->category->label() }}
                </span>
                <p class="line-clamp-2 text-sm font-bold tracking-tight text-slate-800/90 dark:text-slate-100">
                    {{ $publication->title }}
                </p>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2">
            <x-badge color="emerald">{{ $publication->category->label() }}</x-badge>
            <span class="text-[11px] font-medium text-slate-400 tabular-nums dark:text-slate-500">
                {{ new \App\Support\ReadingTime($publication->body) }}
            </span>
        </div>

        <h3 class="mt-3 line-clamp-2 text-base font-semibold leading-snug tracking-tight text-slate-900 dark:text-slate-100">
            <a href="{{ route('publications.show', $publication) }}" class="transition hover:text-emerald-600 dark:hover:text-emerald-400">
                {{ $publication->title }}
            </a>
        </h3>

        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
            {{ $excerpt }}
        </p>

        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
            <div class="flex items-center gap-2 min-w-0">
                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                    {{ mb_strtoupper(mb_substr($publication->user?->name ?? 'KK', 0, 2)) }}
                </span>
                <span class="truncate font-medium text-slate-700 dark:text-slate-300">{{ $publication->user?->name ?? 'Civitas UNRI' }}</span>
            </div>
            <time class="shrink-0 text-[11px] text-slate-400 tabular-nums dark:text-slate-500">
                @datetime($publication->published_at)
            </time>
        </div>
    </div>
</article>
