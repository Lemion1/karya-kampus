@extends('layouts.app')

@section('title', 'Analitik Akademik Admin — KaryaKampus')

@section('content')
    {{-- Glassmorphic Admin Analytics Hero --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white via-slate-50/80 to-emerald-50/40 p-6 shadow-xs sm:p-8 dark:border-slate-800/90 dark:from-slate-900 dark:via-slate-900 dark:to-slate-950">
        {{-- Architectural Grid Pattern with Radial Fade --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.4] dark:opacity-[0.16]"
            style="background-image: linear-gradient(to right, rgba(148, 163, 184, 0.25) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.25) 1px, transparent 1px); background-size: 32px 32px; mask-image: radial-gradient(ellipse 85% 85% at 80% 30%, black 30%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 85% 85% at 80% 30%, black 30%, transparent 100%);"></div>

        {{-- Ambient Emerald & Teal Glow Orbs --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl dark:bg-emerald-500/15"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/3 h-64 w-64 rounded-full bg-teal-300/15 blur-3xl dark:bg-teal-500/10"></div>

        {{-- Specular Top Highlight --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald-400/50 to-transparent"></div>

        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/80 bg-emerald-50/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-emerald-700 dark:border-emerald-800/60 dark:bg-emerald-950/60 dark:text-emerald-300">
                    Panel Administrator
                </span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                    Analitik Akademik <span class="bg-gradient-to-r from-emerald-600 to-teal-500 bg-clip-text text-transparent dark:from-emerald-400 dark:to-teal-300">Kampus</span>
                </h1>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-300">Statistik publikasi per kategori, peringkat fakultas, dan log aktivitas.</p>
            </div>
            <div class="inline-flex items-center gap-2 self-start rounded-xl border border-white/80 bg-white/75 px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200/60 backdrop-blur-md sm:self-auto dark:border-slate-700/60 dark:bg-slate-900/60 dark:text-slate-200 dark:ring-white/10">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span>Total Log Request:</span>
                <span class="font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ $totalLogRequests }}</span>
            </div>
        </div>
    </section>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Views (Reduce)</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ number_format($collectionMetrics['total_views_via_reduce']) }}</p>
            </div>
        </x-card>
        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Karya Populer (&ge;100 views)</p>
                <p class="mt-1 text-2xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $collectionMetrics['popular_count'] }}</p>
            </div>
        </x-card>
        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Diproses via lazyById</p>
                <p class="mt-1 text-2xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $collectionMetrics['lazy_processed'] }}</p>
            </div>
        </x-card>
        <x-card padding="p-5" class="overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <div class="flex items-center gap-4 min-w-0">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Karya Teratas</p>
                    <p class="mt-1 line-clamp-2 text-sm font-semibold leading-snug text-slate-900 dark:text-white" title="{{ $collectionMetrics['top_publication']?->title ?? '-' }}">
                        {{ $collectionMetrics['top_publication']?->title ?? '-' }}
                    </p>
                </div>
            </div>
        </x-card>
    </div>

    {{-- Chart.js Flowbite Analytics Cards --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-card class="dark:bg-slate-900/75 dark:backdrop-blur-md">
            <x-slot:header>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Distribusi Karya per Kategori (Chart.js)</h2>
            </x-slot:header>
            <div class="h-64">
                <canvas id="categoryChart"></canvas>
            </div>
        </x-card>

        <x-card class="dark:bg-slate-900/75 dark:backdrop-blur-md">
            <x-slot:header>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Distribusi Karya per Fakultas (Chart.js)</h2>
            </x-slot:header>
            <div class="h-64">
                <canvas id="facultyChart"></canvas>
            </div>
        </x-card>
    </div>

    {{-- Flowbite Responsive Tables --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-card padding="p-0" class="dark:bg-slate-900/75 dark:backdrop-blur-md">
            <x-slot:header>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Statistik Kategori (Raw SQL)</h2>
            </x-slot:header>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800/70 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Kategori</th>
                            <th scope="col" class="px-6 py-3 text-right">Total Karya</th>
                            <th scope="col" class="px-6 py-3 text-right">Total Views</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($rawCategoryStats as $row)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-6 py-3 font-medium text-slate-900 dark:text-white">{{ $row->category }}</td>
                                <td class="px-6 py-3 text-right tabular-nums">
                                    <x-badge color="emerald">{{ $row->total }}</x-badge>
                                </td>
                                <td class="px-6 py-3 text-right tabular-nums">{{ number_format($row->total_views) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-slate-400">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <x-card padding="p-0" class="dark:bg-slate-900/75 dark:backdrop-blur-md">
            <x-slot:header>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Peringkat Fakultas (Query Builder Join + Having)</h2>
            </x-slot:header>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800/70 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">Fakultas</th>
                            <th scope="col" class="px-6 py-3 text-right">Karya</th>
                            <th scope="col" class="px-6 py-3 text-right">Views</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($facultyRankings as $faculty)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-6 py-3 font-medium text-slate-900 dark:text-white">
                                    {{ $faculty->faculty_name }}
                                    <span class="ml-1 text-xs text-slate-400">({{ $faculty->faculty_code }})</span>
                                </td>
                                <td class="px-6 py-3 text-right tabular-nums">
                                    <x-badge color="slate">{{ $faculty->publication_count }}</x-badge>
                                </td>
                                <td class="px-6 py-3 text-right font-semibold text-emerald-600 tabular-nums dark:text-emerald-400">
                                    {{ number_format($faculty->total_views) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-slate-400">Belum ada data fakultas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            if (typeof Chart === 'undefined') return;

            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#cbd5e1' : '#475569';
            const gridColor = isDark ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.8)';

            const categoryData = {{ Js::from(collect($rawCategoryStats)->map(fn ($r) => ['label' => $r->category, 'total' => (int) $r->total])->values()) }};
            const facultyData = {{ Js::from(collect($facultyRankings)->map(fn ($r) => ['label' => $r->faculty_code, 'total' => (int) $r->publication_count])->values()) }};

            const catCtx = document.getElementById('categoryChart');
            if (catCtx) {
                new Chart(catCtx, {
                    type: 'doughnut',
                    data: {
                        labels: categoryData.map(item => item.label),
                        datasets: [{
                            data: categoryData.map(item => item.total),
                            backgroundColor: ['#059669', '#0d9488', '#d97706', '#475569'],
                            borderWidth: 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: textColor } } },
                    },
                });
            }

            const facCtx = document.getElementById('facultyChart');
            if (facCtx) {
                new Chart(facCtx, {
                    type: 'bar',
                    data: {
                        labels: facultyData.map(item => item.label),
                        datasets: [{
                            label: 'Jumlah Karya',
                            data: facultyData.map(item => item.total),
                            backgroundColor: '#059669',
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { labels: { color: textColor } } },
                        scales: {
                            x: { ticks: { color: textColor }, grid: { display: false } },
                            y: { ticks: { color: textColor }, grid: { color: gridColor } },
                        },
                    },
                });
            }
        })();
    </script>
@endpush
