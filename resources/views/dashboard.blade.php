@extends('layouts.app')

@section('title', 'Dashboard — KaryaKampus')
@section('subtitle', 'Ringkasan aktivitas akademik, karya terbit, dan agenda kampus Anda.')

@inject('metrics', 'App\Services\AcademicMetricsService')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-bold text-slate-900">Halo, {{ $user->name }}</h1>
                @includeWhen($user->is_verified_member, 'partials.verified-badge')
            </div>
            <p class="mt-1 text-sm text-slate-500">
                Peran:
                @switch($user->role->value)
                    @case('admin')
                        <x-badge color="rose">Admin Kampus</x-badge>
                        @break
                    @case('dosen')
                        <x-badge color="indigo">Dosen</x-badge>
                        @break
                    @default
                        <x-badge color="slate">Mahasiswa</x-badge>
                @endswitch
                @if ($user->faculty)
                    <span class="ml-1">• {{ $user->faculty->name }} ({{ $user->faculty->code }})</span>
                @endif
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('profile.show') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Lihat Profil
            </a>
            <a href="{{ route('profile.edit') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Edit Profil
            </a>
        </div>
    </div>

    <div class="mt-6">
        <x-dynamic-component :component="$widgetComponent" :user="$user" :published-count="$publishedCount" />
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Karya Saya</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $publicationsCount }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Karya Terbit (Global)</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $metrics->totalPublished() }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Poin Akademik</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $user->points }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Agenda Mendatang</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $metrics->totalUpcomingEvents() }}</p>
        </x-card>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <x-card class="lg:col-span-2">
            <x-slot:header>
                <h2 class="text-lg font-semibold text-slate-900">Publikasi Terakhir Anda</h2>
            </x-slot:header>

            <div class="divide-y divide-slate-100">
                @forelse ($recentPublications as $publication)
                    @if ($loop->iteration > 5)
                        @break
                    @endif
                    <div @class([
                        'py-3',
                        'bg-indigo-50/40 px-2 rounded-lg' => $loop->first,
                    ])>
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-medium text-slate-900">{{ $loop->iteration }}. {{ $publication->title }}</p>
                            <span class="text-xs text-slate-400">Sisa {{ $loop->remaining }}</span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ $publication->category->label() }} • Status: {{ $publication->status->label() }} • @datetime($publication->created_at)
                        </p>
                    </div>
                @empty
                    <p class="py-3 text-sm text-slate-500">Anda belum memiliki publikasi.</p>
                @endforelse
            </div>

            <x-slot:footer>
                <a href="{{ route('publications.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    Lihat semua publikasi →
                </a>
            </x-slot:footer>
        </x-card>

        <div class="space-y-6">
            <x-card>
                <x-slot:header>
                    <h2 class="text-lg font-semibold text-slate-900">Agenda Kampus Terdekat</h2>
                </x-slot:header>

                <div class="divide-y divide-slate-100">
                    @forelse ($upcomingEvents as $event)
                        @if (! $event->event_date)
                            @continue
                        @endif
                        <div class="py-3">
                            <p class="font-medium text-slate-900">{{ $event->title }}</p>
                            <p class="text-xs text-slate-500">
                                @datetime($event->event_date) • {{ $event->location }}
                            </p>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-slate-500">Tidak ada agenda terdekat.</p>
                    @endforelse
                </div>
            </x-card>

            @includeIsolated('partials.sidebar-tip', [
                'tipTitle' => 'Target Kontribusi Semester',
                'tipBody' => 'Bagikan minimal 3 catatan kuliah untuk membuka lencana Kontributor Aktif.',
            ])

            <div class="flex gap-1">
                @for ($i = 1; $i <= 3; $i++)
                    <span class="h-2 flex-1 rounded-full {{ $i <= min(3, $publicationsCount) ? 'bg-indigo-600' : 'bg-slate-200' }}"></span>
                @endfor
            </div>

            <x-card padding="p-4">
                <x-slot:header>
                    <h3 class="text-sm font-semibold text-slate-900">Live Aktivitas (SSE)</h3>
                </x-slot:header>
                <ul id="sse-activity-feed" class="space-y-1.5 text-xs text-slate-600">
                    <li class="text-slate-400">Menunggu event streaming...</li>
                </ul>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
    @once
        <script>
            window.karyaKampusDashboard = {{ Js::from($chartData) }};

            if (typeof EventSource !== 'undefined') {
                const feed = document.getElementById('sse-activity-feed');
                const source = new EventSource('{{ route('stream.activity') }}');
                source.addEventListener('activity', (event) => {
                    if (!feed) return;
                    const payload = JSON.parse(event.data);
                    if (feed.firstElementChild?.classList.contains('text-slate-400')) {
                        feed.innerHTML = '';
                    }
                    const item = document.createElement('li');
                    item.textContent = `${payload.method} ${payload.path} (${payload.status_code}) • ${payload.duration_ms} ms`;
                    feed.prepend(item);
                    while (feed.children.length > 5) {
                        feed.removeChild(feed.lastElementChild);
                    }
                });
                source.onerror = () => source.close();
            }
        </script>
    @endonce
@endpush
