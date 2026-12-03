@extends('layouts.app')

@section('title', 'Repositori Publikasi — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="font-serif text-2xl font-semibold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Publikasi &amp; Modul Kampus
                </h1>
                <span class="rounded-full border border-slate-200 bg-white px-2.5 py-0.5 font-mono text-[11px] font-medium text-slate-600 tabular-nums dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-300">
                    {{ $publications->total() }} karya
                </span>
            </div>
            <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
                Catatan kuliah, modul praktikum, ringkasan jurnal, dan karya mahasiswa lintas {{ config('campus.short_name') }}.
            </p>
        </div>

        @auth
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('publications.trash') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Tempat Sampah
                </a>
                <a href="{{ route('publications.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tulis Karya
                </a>
            </div>
        @endauth
    </div>

    <div class="mt-6 border-y border-slate-200/80 py-3.5 dark:border-slate-800/80">
        <form id="publication-filter-form" method="GET" action="{{ route('publications.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input id="publication-search-input" type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul catatan kuliah atau modul..."
                    @readonly(false)
                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 py-2 ps-9 pe-3 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
            </div>

            <select id="publication-category-select" name="category"
                class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua Kategori</option>
                @foreach (\App\Enums\PublicationCategory::cases() as $category)
                    <option value="{{ $category->value }}" @selected(request('category') === $category->value)>
                        {{ $category->label() }}
                    </option>
                @endforeach
            </select>

            <select id="publication-faculty-select" name="faculty"
                class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua Fakultas</option>
                @foreach ($faculties ?? [] as $faculty)
                    <option value="{{ $faculty->code }}" @selected(request('faculty') === $faculty->code)>
                        {{ $faculty->code }} — {{ $faculty->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" @disabled(false)
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'category', 'faculty', 'topic']) && (request()->filled('q') || request()->filled('category') || request()->filled('faculty') || request()->filled('topic')))
                    <a href="{{ route('publications.index') }}"
                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div id="publication-list-container" class="mt-6">
    @fragment('publication-list')
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($publications as $publication)
                @php
                    $excerpt = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags(\Illuminate\Support\Str::markdown($publication->body)), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 120);
                @endphp
                <article @class([
                    'group flex flex-col overflow-hidden rounded-xl border bg-white shadow-xs transition hover:border-emerald-300 hover:shadow-md dark:bg-slate-900 dark:hover:border-emerald-700/70',
                    'border-emerald-200 ring-1 ring-emerald-500/20 dark:border-emerald-800/70' => $loop->first,
                    'border-slate-200/80 dark:border-slate-800' => ! $loop->first,
                ]) @style(['border-left-width: 4px' => $loop->first])>
                    <a href="{{ route('publications.show', $publication) }}" class="relative block aspect-[16/9] overflow-hidden bg-slate-100 dark:bg-slate-800">
                        @if ($publication->cover_path)
                            <img src="{{ Storage::disk('public')->url($publication->cover_path) }}" alt="{{ $publication->title }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                        @else
                            <div class="flex h-full w-full flex-col justify-between bg-gradient-to-br from-emerald-50 to-slate-100 p-4 dark:from-emerald-950/50 dark:to-slate-900">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                                    {{ $publication->category->label() }}
                                </span>
                                <p class="line-clamp-2 text-sm font-bold text-slate-800 dark:text-slate-100">{{ $publication->title }}</p>
                            </div>
                        @endif
                    </a>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <x-badge color="emerald">{{ $publication->category->label() }}</x-badge>
                                @if ($publication->user?->faculty)
                                    <x-badge color="slate">{{ $publication->user->faculty->code }}</x-badge>
                                @endif
                                @if ($publication->document_path)
                                    <x-badge color="amber">PDF</x-badge>
                                @endif
                            </div>
                            <span class="text-[11px] font-medium text-slate-400 tabular-nums dark:text-slate-500">#{{ $loop->iteration }}</span>
                        </div>

                        <h2 class="mt-3 line-clamp-2 text-base font-semibold leading-snug text-slate-900 dark:text-white">
                            <a href="{{ route('publications.show', $publication) }}" class="transition hover:text-emerald-600 dark:hover:text-emerald-400">
                                {{ $publication->title }}
                            </a>
                        </h2>

                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                            {{ $excerpt }}
                        </p>

                        @if ($publication->topics->isNotEmpty())
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($publication->topics->take(3) as $topic)
                                    <a href="{{ route('publications.index', ['topic' => $topic->slug]) }}"
                                        class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-emerald-950/60 dark:hover:text-emerald-300">
                                        #{{ $topic->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                    {{ mb_strtoupper(mb_substr($publication->user?->name ?? 'KK', 0, 2)) }}
                                </span>
                                <span class="truncate font-medium text-slate-700 dark:text-slate-300">{{ $publication->user?->name ?? 'Civitas UNRI' }}</span>
                            </div>
                            <div class="flex shrink-0 items-center gap-2 text-[11px] tabular-nums">
                                <span>{{ new \App\Support\ReadingTime($publication->body) }}</span>
                                <span>•</span>
                                <span>{{ number_format($publication->views_count) }} views</span>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    @unless(request()->filled('q'))
                        <x-empty-state title="Belum ada publikasi terbit" description="Jadilah yang pertama membagikan catatan kuliah atau modul praktikum." />
                    @else
                        <x-empty-state title="Tidak ditemukan" description="Tidak ada publikasi yang cocok dengan kata kunci pencarian Anda." />
                    @endunless
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $publications->links() }}
        </div>
    @endfragment
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('publication-filter-form');
            const input = document.getElementById('publication-search-input');
            const categorySelect = document.getElementById('publication-category-select');
            const facultySelect = document.getElementById('publication-faculty-select');
            const container = document.getElementById('publication-list-container');
            if (!form || !container) return;

            let timer;
            const loadFragment = async () => {
                const params = new URLSearchParams(new FormData(form));
                params.set('fragment', '1');
                const res = await fetch(`${form.action}?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (res.ok) {
                    container.innerHTML = await res.text();
                }
            };

            input?.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(loadFragment, 250);
            });
            categorySelect?.addEventListener('change', loadFragment);
            facultySelect?.addEventListener('change', loadFragment);
        })();
    </script>
@endpush
