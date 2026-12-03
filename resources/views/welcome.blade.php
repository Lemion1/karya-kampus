@extends('layouts.app')

@section('title', 'KaryaKampus — Portal Akademik Kampus')

@inject('metrics', 'App\Services\AcademicMetricsService')

@section('content')
    {{-- Editorial Split Hero --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white via-slate-50/70 to-emerald-50/40 px-6 py-10 shadow-xs sm:px-10 sm:py-14 dark:border-slate-800/90 dark:from-slate-900 dark:via-slate-900 dark:to-slate-950">
        {{-- Architectural Grid Pattern with Radial Fade --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.45] dark:opacity-[0.18]"
            style="background-image: linear-gradient(to right, rgba(148, 163, 184, 0.25) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.25) 1px, transparent 1px); background-size: 36px 36px; mask-image: radial-gradient(ellipse 85% 85% at 65% 40%, black 30%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 85% 85% at 65% 40%, black 30%, transparent 100%);"></div>

        {{-- Ambient Emerald & Teal Glow Orbs --}}
        <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl dark:bg-emerald-500/15"></div>
        <div class="pointer-events-none absolute -bottom-24 right-1/4 h-72 w-72 rounded-full bg-teal-300/20 blur-3xl dark:bg-teal-500/10"></div>
        <div class="pointer-events-none absolute -left-24 top-1/3 h-64 w-64 rounded-full bg-emerald-300/15 blur-3xl dark:bg-emerald-600/10"></div>

        {{-- Subtle Geometric Architectural Rings --}}
        <svg class="pointer-events-none absolute -right-12 -bottom-16 h-80 w-80 text-emerald-500/10 dark:text-emerald-400/10" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <circle cx="100" cy="100" r="90" stroke="currentColor" stroke-width="0.75" stroke-dasharray="4 4" />
            <circle cx="100" cy="100" r="64" stroke="currentColor" stroke-width="0.75" />
            <circle cx="100" cy="100" r="38" stroke="currentColor" stroke-width="0.75" stroke-dasharray="2 3" />
        </svg>

        <div class="relative grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-800/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    Repositori Akademik Terstruktur
                </span>

                <h1 class="mt-4 font-serif text-3xl font-semibold tracking-tight text-slate-900 sm:text-[3.1rem] sm:leading-[1.08] dark:text-white">
                    Arsip Pengetahuan Kampus dalam
                    <span class="bg-gradient-to-r from-emerald-600 to-teal-500 bg-clip-text italic text-transparent dark:from-emerald-400 dark:to-teal-300">Satu Portal</span>
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 dark:text-slate-300">
                    Temukan catatan kuliah terkurasi, modul praktikum, ringkasan jurnal, serta agenda seminar dan lomba ilmiah dari seluruh fakultas.
                </p>

                <form method="GET" action="{{ route('publications.index') }}"
                    class="mt-7 flex items-center gap-2 rounded-xl border border-slate-200/90 bg-white/85 p-1.5 shadow-sm backdrop-blur-md transition focus-within:border-emerald-500/70 focus-within:ring-2 focus-within:ring-emerald-500/20 dark:border-slate-700/80 dark:bg-slate-950/65 dark:focus-within:border-emerald-500/60">
                    <div class="relative flex flex-1 items-center">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                        <input id="hero-search" type="search" name="q" placeholder="Cari catatan kuliah, modul praktikum, atau topik..."
                            class="block w-full rounded-lg border-0 bg-transparent py-2 ps-9 pe-2 text-sm text-slate-900 placeholder-slate-400 focus:!bg-transparent focus:outline-none focus:ring-0 dark:bg-transparent dark:text-white dark:placeholder-slate-400 dark:focus:!bg-transparent">
                        <kbd class="me-1 hidden shrink-0 items-center rounded border border-slate-200 bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] font-medium text-slate-500 sm:inline-flex dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400" title="Tekan / untuk mencari">/</kbd>
                    </div>
                    <button type="submit"
                        class="inline-flex shrink-0 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                        Cari Karya
                    </button>
                </form>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-slate-400 dark:text-slate-500">Kategori cepat:</span>
                    @foreach (\App\Enums\PublicationCategory::cases() as $cat)
                        <a href="{{ route('categories.show', $cat) }}"
                            class="group inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white/75 px-3 py-1 text-xs font-medium text-slate-700 backdrop-blur-xs transition hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700/80 dark:bg-slate-800/70 dark:text-slate-300 dark:hover:border-emerald-500/50 dark:hover:bg-emerald-950/50 dark:hover:text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500/70 transition group-hover:bg-emerald-500 dark:group-hover:bg-emerald-400"></span>
                            {{ $cat->label() }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative overflow-hidden rounded-xl border border-white/80 bg-white/75 p-6 shadow-lg shadow-slate-900/5 ring-1 ring-slate-200/60 backdrop-blur-xl dark:border-slate-700/60 dark:bg-slate-900/60 dark:shadow-2xl dark:shadow-black/40 dark:ring-white/10">
                    {{-- Specular Top Highlight --}}
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald-400/60 to-transparent"></div>
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-slate-700/70">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Sorotan Kampus · UNRI</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50/90 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-950/60 dark:text-emerald-300">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                            </span>
                            Aktif
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-lg border border-slate-200/70 bg-white/60 px-3.5 py-2.5 dark:border-slate-700/60 dark:bg-slate-800/50">
                            <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Fakultas</p>
                            <p class="mt-0.5 text-lg font-bold text-slate-900 tabular-nums dark:text-white">{{ $metrics->totalFaculties() }}</p>
                        </div>
                        <div class="rounded-lg border border-slate-200/70 bg-white/60 px-3.5 py-2.5 dark:border-slate-700/60 dark:bg-slate-800/50">
                            <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Program Studi</p>
                            <p class="mt-0.5 text-lg font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ $metrics->totalStudyPrograms() }}</p>
                        </div>
                    </div>

                    @if ($topPub = $metrics->topPublished())
                        <a href="{{ route('publications.show', $topPub) }}"
                            class="group mt-3 block rounded-lg border border-slate-200/70 bg-white/60 p-3.5 transition hover:border-emerald-400/60 hover:bg-emerald-50/40 dark:border-slate-700/60 dark:bg-slate-800/40 dark:hover:border-emerald-500/40 dark:hover:bg-slate-800/75">
                            <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                <span class="text-emerald-600 dark:text-emerald-400">Karya Terpopuler</span>
                                <span class="tabular-nums">{{ number_format($topPub->views_count) }}x dibaca</span>
                            </div>
                            <p class="mt-1 line-clamp-1 text-sm font-semibold text-slate-800 transition group-hover:text-emerald-700 dark:text-slate-100 dark:group-hover:text-emerald-300">
                                {{ $topPub->title }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                {{ $topPub->category->label() }}@if ($topPub->user) · {{ $topPub->user->name }}@endif
                            </p>
                        </a>
                    @endif

                    <div class="mt-5 flex gap-2.5">
                        @auth
                            <a href="{{ route('publications.create') }}" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-center text-xs font-semibold text-white transition hover:bg-emerald-500">
                                + Unggah Karya
                            </a>
                            <a href="{{ route('dashboard') }}" class="flex-1 rounded-lg border border-slate-300 bg-white/80 px-4 py-2 text-center text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-200 dark:hover:bg-slate-800">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-center text-xs font-semibold text-white transition hover:bg-emerald-500">
                                Gabung Sekarang
                            </a>
                            <a href="{{ route('explore.index') }}" class="flex-1 rounded-lg border border-slate-300 bg-white/80 px-4 py-2 text-center text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-200 dark:hover:bg-slate-800">
                                Jelajah Karya
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Strip --}}
    <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Karya Terbit</p>
                <p class="text-xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $metrics->totalPublished() }}</p>
            </div>
        </x-card>

        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Views</p>
                <p class="text-xl font-bold text-slate-900 tabular-nums dark:text-white">{{ number_format($metrics->totalViews()) }}</p>
            </div>
        </x-card>

        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Agenda Kampus</p>
                <p class="text-xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $metrics->totalUpcomingEvents() }}</p>
            </div>
        </x-card>

        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Unduhan Aman</p>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">Signed URL</p>
            </div>
        </x-card>
    </section>

    {{-- Publikasi Terbaru & Agenda --}}
    <section class="mt-12 grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Publikasi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Catatan kuliah, modul praktikum, dan karya terbaru civitas.</p>
                </div>
                <a href="{{ route('publications.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                    Lihat Semua →
                </a>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                @each('partials.publication-card', $latestPublications, 'publication', 'partials.empty-publications')
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Agenda Mendatang</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Seminar, workshop, &amp; kompetisi kampus.</p>
                </div>
                <a href="{{ route('events.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                    Semua →
                </a>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($upcomingEvents as $event)
                    <div class="flex gap-3.5 rounded-xl border border-slate-200/80 bg-white p-4 shadow-xs transition hover:border-emerald-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-700/70">
                        <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                            <span class="text-base font-extrabold leading-none tabular-nums">{{ $event->event_date->format('d') }}</span>
                            <span class="mt-0.5 text-[10px] font-semibold uppercase">{{ $event->event_date->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="line-clamp-2 text-sm font-semibold text-slate-900 dark:text-white">
                                <a href="{{ route('events.show', $event) }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">
                                    {{ $event->title }}
                                </a>
                            </h3>
                            <p class="mt-1 flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </p>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada agenda" description="Agenda seminar dan lomba kampus terbaru akan tampil di sini." />
                @endforelse
            </div>
        </div>
    </section>

    {{-- Editorial Dark Slate CTA --}}
    <section class="mt-14 rounded-2xl border border-slate-800 bg-slate-900 px-6 py-10 text-white shadow-sm sm:px-10 dark:bg-slate-900">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div class="max-w-xl">
                <h2 class="text-2xl font-bold tracking-tight">Punya Catatan Kuliah atau Modul Praktikum?</h2>
                <p class="mt-2 text-sm text-slate-300">
                    Publikasikan karya akademik Anda di KaryaKampus, bangun portofolio ilmiah, dan bantu sesama mahasiswa belajar lebih terarah.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-3">
                @auth
                    <a href="{{ route('publications.create') }}" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-500">
                        Mulai Menulis
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-500">
                        Daftar Gratis
                    </a>
                    <a href="{{ route('about') }}" class="rounded-lg border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-200 transition hover:bg-slate-800">
                        Pelajari Lebih Lanjut
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('keydown', function (event) {
        if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) {
            return;
        }
        const tag = (event.target.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'textarea' || tag === 'select' || event.target.isContentEditable) {
            return;
        }
        const searchInput = document.getElementById('hero-search');
        if (searchInput) {
            event.preventDefault();
            searchInput.focus();
        }
    });
</script>
@endpush
