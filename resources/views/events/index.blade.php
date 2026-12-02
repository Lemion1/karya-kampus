@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Agenda Seminar & Lomba Kampus</h1>
        <a href="{{ route('events.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + Buat Agenda
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($events as $event)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-semibold text-indigo-600">{{ $event->event_date->translatedFormat('d M Y, H:i') }} WIB</p>
                <h2 class="mt-2 text-base font-semibold text-slate-900">
                    <a href="{{ route('events.show', $event) }}" class="hover:text-indigo-600">{{ $event->title }}</a>
                </h2>
                <p class="mt-1 text-xs text-slate-500">{{ $event->location }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada agenda kampus.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
