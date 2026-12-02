@extends('layouts.app')

@section('title', 'Analitik Akademik Admin — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Analitik Akademik Kampus</h1>
            <p class="text-sm text-slate-500">Statistik publikasi per kategori, peringkat fakultas, dan log aktivitas.</p>
        </div>
        <x-badge color="indigo">Total Log Request: {{ $totalLogRequests }}</x-badge>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card padding="p-5">
            <p class="text-xs uppercase text-slate-500">Total Views (Reduce)</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">{{ $collectionMetrics['total_views_via_reduce'] }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs uppercase text-slate-500">Karya Populer (&ge;100 views)</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $collectionMetrics['popular_count'] }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs uppercase text-slate-500">Diproses via lazyById</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $collectionMetrics['lazy_processed'] }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs uppercase text-slate-500">Karya Teratas</p>
            <p class="mt-2 truncate text-sm font-semibold text-slate-800">
                {{ $collectionMetrics['top_publication']?->title ?? '-' }}
            </p>
        </x-card>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-card>
            <x-slot:header>
                <h2 class="font-semibold text-slate-900">Statistik Kategori (Raw SQL)</h2>
            </x-slot:header>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse ($rawCategoryStats as $row)
                    <div class="flex items-center justify-between py-2.5">
                        <span class="font-medium text-slate-700">{{ $row->category }}</span>
                        <span class="text-slate-500">{{ $row->total }} karya • {{ $row->total_views }} views</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data.</p>
                @endforelse
            </div>
        </x-card>

        <x-card>
            <x-slot:header>
                <h2 class="font-semibold text-slate-900">Peringkat Fakultas (Query Builder Join + Having)</h2>
            </x-slot:header>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse ($facultyRankings as $faculty)
                    <div class="flex items-center justify-between py-2.5">
                        <span class="font-medium text-slate-700">{{ $faculty->faculty_name }} ({{ $faculty->faculty_code }})</span>
                        <span class="text-slate-500">{{ $faculty->publication_count }} karya • {{ $faculty->total_views }} views</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data fakultas.</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <x-card>
            <x-slot:header>
                <h2 class="font-semibold text-slate-900">Distribusi Karya per Kategori (Chart.js)</h2>
            </x-slot:header>
            <div class="h-64">
                <canvas id="categoryChart"></canvas>
            </div>
        </x-card>

        <x-card>
            <x-slot:header>
                <h2 class="font-semibold text-slate-900">Distribusi Karya per Fakultas (Chart.js)</h2>
            </x-slot:header>
            <div class="h-64">
                <canvas id="facultyChart"></canvas>
            </div>
        </x-card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            if (typeof Chart === 'undefined') return;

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
                            backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ec4899'],
                        }],
                    },
                    options: { responsive: true, maintainAspectRatio: false },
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
                            backgroundColor: '#4f46e5',
                            borderRadius: 6,
                        }],
                    },
                    options: { responsive: true, maintainAspectRatio: false },
                });
            }
        })();
    </script>
@endpush
