@extends('layouts.app')

@section('title', $event->title.' — KaryaKampus')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <x-card padding="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                <span class="tabular-nums">@datetime($event->event_date) WIB</span>
                <span>•</span>
                <span>{{ $event->location }}</span>
            </div>

            <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">{{ $event->title }}</h1>
            <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">Penyelenggara: {{ $event->user?->name ?? 'Civitas UNRI' }}</p>

            @if ($event->poster_path)
                <img src="{{ Storage::disk('public')->url($event->poster_path) }}" alt="{{ $event->title }}"
                    class="mt-6 max-h-96 w-full rounded-xl border border-slate-200/80 object-cover dark:border-slate-800">
            @endif

            <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                {{ $event->description }}
            </div>

            @if ($event->registration_url)
                <div class="mt-6">
                    <a href="{{ $event->registration_url }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Daftar Sekarang
                    </a>
                </div>
            @endif

            @canany(['update', 'delete'], $event)
                <div class="mt-6 flex gap-2.5 border-t border-slate-100 pt-5 dark:border-slate-800">
                    @can('update', $event)
                        <a href="{{ route('events.edit', $event) }}"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                            Edit Agenda
                        </a>
                    @endcan
                    @can('delete', $event)
                        <button type="button" data-modal-target="delete-event-modal" data-modal-toggle="delete-event-modal"
                            class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">
                            Hapus
                        </button>

                        <x-confirm-modal
                            id="delete-event-modal"
                            title="Hapus Agenda Kampus?"
                            message="Agenda ini akan dihapus secara permanen beserta poster acaranya."
                            confirm-label="Ya, Hapus"
                            :action="route('events.destroy', $event)"
                            method="DELETE" />
                    @endcan
                </div>
            @endcanany
        </x-card>

        <x-card padding="p-6 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                Diskusi Agenda (<span class="tabular-nums">{{ $event->comments->count() }}</span>)
            </h2>

            <div class="mt-5 space-y-3">
                @forelse ($event->comments as $comment)
                    <div class="flex items-start gap-3 rounded-xl border border-slate-200/70 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/50">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                            {{ mb_strtoupper(mb_substr($comment->user?->name ?? 'KK', 0, 2)) }}
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white">{{ $comment->user?->name ?? 'Civitas UNRI' }}</p>
                                <span class="text-[11px] text-slate-400 dark:text-slate-500">{{ $comment->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada diskusi pada agenda ini.</p>
                @endforelse
            </div>
        </x-card>
    </div>
@endsection
