@extends('layouts.app')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8">
        <p class="text-xs font-semibold text-indigo-600">@datetime($event->event_date) WIB • {{ $event->location }}</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $event->title }}</h1>
        <p class="mt-1 text-sm text-slate-500">Penyelenggara: {{ $event->user->name }}</p>

        @if ($event->poster_path)
            <img src="{{ Storage::disk('public')->url($event->poster_path) }}" alt="{{ $event->title }}"
                class="mt-6 max-h-80 w-full rounded-xl object-cover">
        @endif

        <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-700">
            {{ $event->description }}
        </div>

        @if ($event->registration_url)
            <div class="mt-6">
                <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer"
                    class="inline-block rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Daftar Sekarang
                </a>
            </div>
        @endif

        @canany(['update', 'delete'], $event)
            <div class="mt-6 flex gap-3 border-t border-slate-100 pt-4">
                @can('update', $event)
                    <a href="{{ route('events.edit', $event) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Edit
                    </a>
                @endcan
                @can('delete', $event)
                    <form method="POST" action="{{ route('events.destroy', $event) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                            Hapus
                        </button>
                    </form>
                @endcan
            </div>
        @endcanany
    </x-card>
@endsection
