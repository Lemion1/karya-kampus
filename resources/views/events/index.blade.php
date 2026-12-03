@extends('layouts.app')

@section('title', 'Agenda Kampus — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="font-serif text-2xl font-semibold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Agenda Seminar &amp; Lomba Kampus
                </h1>
                <span class="rounded-full border border-slate-200 bg-white px-2.5 py-0.5 font-mono text-[11px] font-medium text-slate-600 tabular-nums dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-300">
                    {{ $events->total() }} agenda
                </span>
            </div>
            <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
                Jadwal seminar ilmiah, workshop praktikum, dan kompetisi mahasiswa terkini.
            </p>
        </div>

        @can('create', \App\Models\StudyEvent::class)
            <a href="{{ route('events.create') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Agenda
            </a>
        @endcan
    </div>

    <div class="mt-6 border-y border-slate-200/80 py-3.5 dark:border-slate-800/80">
        <form method="GET" action="{{ route('events.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi agenda..."
                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 py-2 ps-9 pe-3 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400">
            </div>
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Cari
            </button>
        </form>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($events as $event)
            <article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-xs transition hover:border-emerald-300 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-700/70">
                @if ($event->poster_path)
                    <img src="{{ Storage::disk('public')->url($event->poster_path) }}" alt="{{ $event->title }}"
                        class="aspect-[16/9] w-full object-cover">
                @endif
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start gap-3">
                        <div class="flex h-11 w-11 shrink-0 flex-col items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                            <span class="text-sm font-extrabold leading-none tabular-nums">{{ $event->event_date->format('d') }}</span>
                            <span class="mt-0.5 text-[10px] font-semibold uppercase">{{ $event->event_date->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0">
                            <h2 class="line-clamp-2 text-base font-semibold text-slate-900 dark:text-white">
                                <a href="{{ route('events.show', $event) }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">
                                    {{ $event->title }}
                                </a>
                            </h2>
                            <p class="mt-1 flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="truncate">{{ $event->location }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full">
                <x-empty-state title="Belum ada agenda kampus" description="Agenda seminar, workshop, dan lomba akan tampil di sini." />
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $events->links() }}
    </div>
@endsection
