@extends('layouts.app')

@section('title', 'KaryaKampus — Portal Akademik Kampus')

@inject('metrics', 'App\Services\AcademicMetricsService')

@section('content')
    {{-- Editorial Split Hero --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white px-6 py-10 shadow-xs sm:px-10 sm:py-14 dark:border-slate-800 dark:bg-slate-900">
        <div class="pointer-events-none absolute inset-0 opacity-30 dark:opacity-15"
            style="background-image: radial-gradient(#94a3b8 1px, transparent 1px); background-size: 22px 22px;"></div>

        <div class="relative grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-800/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    Repositori Akademik Terstruktur
                </span>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl dark:text-white">
                    Arsip Pengetahuan Kampus dalam Satu Portal
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600 dark:text-slate-300">
                    Temukan catatan kuliah terkurasi, modul praktikum, ringkasan jurnal, serta agenda seminar dan lomba ilmiah dari seluruh fakultas.
                </p>

                <form method="GET" action="{{ route('publications.index') }}" class="mt-7 flex flex-col gap-2.5 sm:flex-row">
                    <div class="relative flex-1">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5 text-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </div>
                        <input type="search" name="q" placeholder="Cari catatan kuliah, modul praktikum, atau topik..."
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 py-2.5 ps-10 pe-4 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                        Cari Karya
                    </button>
                </form>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-slate-400 dark:text-slate-500">Kategori cepat:</span>
                    @foreach (\App\Enums\PublicationCategory::cases() as $cat)
                        <a href="{{ route('categories.show', $cat) }}"
                            class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:border-emerald-700 dark:hover:text-emerald-300">
                            {{ $cat->label() }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/90 p-6 dark:border-slate-800 dark:bg-slate-800/60">
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-slate-700">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Highlight Akademik</span>
                        <x-badge color="emerald">Aktif</x-badge>
                    </div>
                    <dl class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <dt class="text-sm text-slate-600 dark:text-slate-300">Publikasi Terbit</dt>
                            <dd class="text-lg font-bold text-slate-900 tabular-nums dark:text-white">{{ $metrics->totalPublished() }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-sm text-slate-600 dark:text-slate-300">Total Pembacaan</dt>
                            <dd class="text-lg font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ number_format($metrics->totalViews()) }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-sm text-slate-600 dark:text-slate-300">Agenda Mendatang</dt>
                            <dd class="text-lg font-bold text-amber-600 tabular-nums dark:text-amber-400">{{ $metrics->totalUpcomingEvents() }}</dd>
                        </div>
                    </dl>
                    <div class="mt-6 flex gap-2.5">
                        @auth
                            <a href="{{ route('publications.create') }}" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-center text-xs font-semibold text-white hover:bg-emerald-700">
                                + Unggah Karya
                            </a>
                            <a href="{{ route('dashboard') }}" class="flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-emerald-600 px-4 py-2 text-center text-xs font-semibold text-white hover:bg-emerald-700">
                                Gabung Sekarang
                            </a>
                            <a href="{{ route('explore.index') }}" class="flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-xs font-semibold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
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
        <x-card padding="p-5" class="flex items-center gap-4">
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

        <x-card padding="p-5" class="flex items-center gap-4">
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

        <x-card padding="p-5" class="flex items-center gap-4">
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

        <x-card padding="p-5" class="flex items-center gap-4">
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
                @auth
                    <a href="{{ route('events.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                        Semua →
                    </a>
                @endauth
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
                                <a href="{{ auth()->check() ? route('events.show', $event) : route('login') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">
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
