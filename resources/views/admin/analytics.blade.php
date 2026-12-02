@extends('layouts.app')

@section('title', 'Analitik Akademik Admin — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Panel Administrator</span>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-white">Analitik Akademik Kampus</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Statistik publikasi per kategori, peringkat fakultas, dan log aktivitas.</p>
        </div>
        <x-badge color="emerald" class="tabular-nums">Total Log Request: {{ $totalLogRequests }}</x-badge>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Views (Reduce)</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ number_format($collectionMetrics['total_views_via_reduce']) }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Karya Populer (&ge;100 views)</p>
            <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $collectionMetrics['popular_count'] }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Diproses via lazyById</p>
            <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $collectionMetrics['lazy_processed'] }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Karya Teratas</p>
            <p class="mt-2 truncate text-sm font-semibold text-slate-900 dark:text-white">
                {{ $collectionMetrics['top_publication']?->title ?? '-' }}
            </p>
        </x-card>
    </div>

    {{-- Chart.js Flowbite Analytics Cards --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-card>
            <x-slot:header>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Distribusi Karya per Kategori (Chart.js)</h2>
            </x-slot:header>
            <div class="h-64">
                <canvas id="categoryChart"></canvas>
            </div>
        </x-card>

        <x-card>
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
        <x-card padding="p-0">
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

        <x-card padding="p-0">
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
