@extends('layouts.app')

@section('title', 'Agenda Kampus — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Agenda Seminar &amp; Lomba Kampus</h1>
        <a href="{{ route('events.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Buat Agenda
        </a>
    </div>

    <form method="GET" action="{{ route('events.index') }}" class="mt-6 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi agenda..."
            class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            Cari
        </button>
    </form>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($events as $event)
            <x-card padding="p-5">
                @if ($event->poster_path)
                    <img src="{{ Storage::disk('public')->url($event->poster_path) }}" alt="{{ $event->title }}"
                        class="mb-3 h-36 w-full rounded-lg object-cover">
                @endif
                <p class="text-xs font-semibold text-indigo-600">@datetime($event->event_date) WIB</p>
                <h2 class="mt-2 text-base font-semibold text-slate-900">
                    <a href="{{ route('events.show', $event) }}" class="hover:text-indigo-600">{{ $event->title }}</a>
                </h2>
                <p class="mt-1 text-xs text-slate-500">{{ $event->location }}</p>
            </x-card>
        @empty
            <p class="text-sm text-slate-500">Belum ada agenda kampus.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
