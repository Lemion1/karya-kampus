@extends('layouts.app')

@section('title', 'Dashboard — KaryaKampus')
@section('subtitle', 'Ringkasan aktivitas akademik, karya terbit, dan agenda kampus Anda.')

@inject('metrics', 'App\Services\AcademicMetricsService')

@section('content')
    {{-- Glassmorphic Profile & Academic Summary Hero --}}
    <section class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white via-slate-50/80 to-emerald-50/40 p-6 shadow-xs sm:p-8 dark:border-slate-800/90 dark:from-slate-900 dark:via-slate-900 dark:to-slate-950">
        {{-- Architectural Grid Pattern with Radial Fade --}}
        <div class="pointer-events-none absolute inset-0 opacity-[0.4] dark:opacity-[0.16]"
            style="background-image: linear-gradient(to right, rgba(148, 163, 184, 0.25) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.25) 1px, transparent 1px); background-size: 32px 32px; mask-image: radial-gradient(ellipse 85% 85% at 75% 30%, black 30%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 85% 85% at 75% 30%, black 30%, transparent 100%);"></div>

        {{-- Ambient Emerald & Teal Glow Orbs --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl dark:bg-emerald-500/15"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/4 h-64 w-64 rounded-full bg-teal-300/15 blur-3xl dark:bg-teal-500/10"></div>

        {{-- Specular Top Highlight --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald-400/50 to-transparent"></div>

        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                @if ($user->avatar_path)
                    <img src="{{ Storage::disk('public')->url($user->avatar_path) }}" alt="{{ $user->name }}"
                        class="h-14 w-14 rounded-full object-cover ring-2 ring-emerald-500/40 shadow-sm">
                @else
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-base font-bold text-emerald-700 ring-2 ring-emerald-500/30 dark:bg-emerald-950/80 dark:text-emerald-300">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                    </div>
                @endif

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Halo, {{ $user->name }}</h1>
                        @includeWhen($user->is_verified_member, 'partials.verified-badge')
                    </div>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <span>Peran:</span>
                        @switch($user->role->value)
                            @case('admin')
                                <x-badge color="rose">Admin Kampus</x-badge>
                                @break
                            @case('dosen')
                                <x-badge color="emerald">Dosen</x-badge>
                                @break
                            @default
                                <x-badge color="slate">Mahasiswa</x-badge>
                        @endswitch
                        @if ($user->faculty)
                            <span>• {{ $user->faculty->name }} ({{ $user->faculty->code }})</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('publications.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tulis Karya
                </a>
                <a href="{{ route('profile.show') }}"
                    class="rounded-lg border border-slate-200/90 bg-white/80 px-4 py-2 text-xs font-semibold text-slate-700 backdrop-blur-xs transition hover:bg-slate-50 dark:border-slate-700/80 dark:bg-slate-800/75 dark:text-slate-200 dark:hover:bg-slate-700/80">
                    Profil Saya
                </a>
            </div>
        </div>

        <div class="relative mt-6 rounded-xl bg-white/60 backdrop-blur-md dark:bg-slate-950/40">
            <x-dynamic-component :component="$widgetComponent" :user="$user" :published-count="$publishedCount" />
        </div>
    </section>

    {{-- 4 KPI Stat Cards --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Karya Saya</p>
                <p class="mt-0.5 text-2xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $publicationsCount }}</p>
            </div>
        </x-card>

        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Karya Terbit (Global)</p>
                <p class="mt-0.5 text-2xl font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ $metrics->totalPublished() }}</p>
            </div>
        </x-card>

        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Poin Akademik</p>
                <p class="mt-0.5 text-2xl font-bold text-amber-600 tabular-nums dark:text-amber-400">{{ $user->points }}</p>
            </div>
        </x-card>

        <x-card padding="p-5" class="flex items-center gap-4 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300/70 hover:shadow-md dark:bg-slate-900/75 dark:backdrop-blur-md dark:hover:border-emerald-500/40 dark:hover:bg-slate-900/90">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </span>
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Agenda Mendatang</p>
                <p class="mt-0.5 text-2xl font-bold text-slate-900 tabular-nums dark:text-white">{{ $metrics->totalUpcomingEvents() }}</p>
            </div>
        </x-card>
    </div>

    {{-- Main 2-Column Layout --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card class="dark:bg-slate-900/75 dark:backdrop-blur-md">
                <x-slot:header>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Publikasi Terakhir Anda</h2>
                </x-slot:header>

                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($recentPublications as $publication)
                        @if ($loop->iteration > 5)
                            @break
                        @endif
                        <div @class([
                            'py-3.5',
                            'rounded-lg bg-emerald-50/50 px-3 dark:bg-emerald-950/30' => $loop->first,
                        ])>
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('publications.show', $publication) }}" class="font-medium text-slate-900 hover:text-emerald-600 dark:text-slate-100 dark:hover:text-emerald-400">
                                    {{ $loop->iteration }}. {{ $publication->title }}
                                </a>
                                <span class="text-xs text-slate-400 tabular-nums dark:text-slate-500">Sisa {{ $loop->remaining }}</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $publication->category->label() }} • Status: {{ $publication->status->label() }} • @datetime($publication->created_at)
                            </p>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-slate-500 dark:text-slate-400">Anda belum memiliki publikasi.</p>
                    @endforelse
                </div>

                <x-slot:footer>
                    <a href="{{ route('publications.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                        Lihat semua publikasi →
                    </a>
                </x-slot:footer>
            </x-card>

            <x-card class="dark:bg-slate-900/75 dark:backdrop-blur-md">
                <x-slot:header>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Agenda Kampus Terdekat</h2>
                </x-slot:header>

                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($upcomingEvents as $event)
                        @if (! $event->event_date)
                            @continue
                        @endif
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div>
                                <a href="{{ route('events.show', $event) }}" class="font-medium text-slate-900 hover:text-emerald-600 dark:text-slate-100 dark:hover:text-emerald-400">
                                    {{ $event->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    @datetime($event->event_date) • {{ $event->location }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-slate-500 dark:text-slate-400">Tidak ada agenda terdekat.</p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            @includeIsolated('partials.sidebar-tip', [
                'tipTitle' => 'Target Kontribusi Semester',
                'tipBody' => 'Bagikan minimal 3 catatan kuliah untuk membuka lencana Kontributor Aktif.',
            ])

            <div class="flex gap-1.5">
                @for ($i = 1; $i <= 3; $i++)
                    <span class="h-2 flex-1 rounded-full {{ $i <= min(3, $publicationsCount) ? 'bg-emerald-600' : 'bg-slate-200 dark:bg-slate-800' }}"></span>
                @endfor
            </div>

            <x-card padding="p-5" class="dark:bg-slate-900/75 dark:backdrop-blur-md">
                <x-slot:header>
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Live Aktivitas (SSE)</h3>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                            Live
                        </span>
                    </div>
                </x-slot:header>
                <ol id="sse-activity-feed" class="relative space-y-3 border-s border-slate-200 ps-4 text-xs text-slate-600 dark:border-slate-700 dark:text-slate-300">
                    <li class="text-slate-400 dark:text-slate-500">Menunggu event streaming...</li>
                </ol>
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
                    item.className = 'relative';
                    item.innerHTML = `<span class="absolute -start-[21px] top-1 h-2.5 w-2.5 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900"></span><span class="font-mono text-[11px] font-semibold text-slate-800 dark:text-slate-200"></span> <span class="text-slate-500 dark:text-slate-400 tabular-nums"></span>`;
                    item.querySelector('span.font-mono').textContent = `${payload.method} ${payload.path}`;
                    item.querySelector('span.text-slate-500').textContent = `(${payload.status_code}) • ${payload.duration_ms} ms`;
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
