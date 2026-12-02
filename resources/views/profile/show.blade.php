@extends('layouts.app')

@section('title', 'Profil Akademik — KaryaKampus')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <x-card padding="p-0" class="overflow-hidden">
            <div class="h-28 bg-gradient-to-r from-slate-800 via-slate-900 to-emerald-950"></div>

            <div class="px-6 pb-8 sm:px-8">
                <div class="-mt-12 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="flex items-end gap-4">
                        @if ($user->avatar_path)
                            <img src="{{ Storage::disk('public')->url($user->avatar_path) }}" alt="{{ $user->name }}"
                                class="h-24 w-24 rounded-2xl border-4 border-white object-cover shadow-sm dark:border-slate-900">
                        @else
                            <div class="flex h-24 w-24 items-center justify-center rounded-2xl border-4 border-white bg-emerald-100 text-2xl font-bold text-emerald-700 shadow-sm dark:border-slate-900 dark:bg-emerald-950 dark:text-emerald-300">
                                {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                            </div>
                        @endif

                        <div class="pb-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $user->name }}</h1>
                                @if ($user->is_verified_member)
                                    @include('partials.verified-badge')
                                @endif
                            </div>
                            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                                {{ $user->email }} • {{ $user->phone ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                        Edit Profil
                    </a>
                </div>

                <dl class="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-2 dark:border-slate-800">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">Peran &amp; Poin</dt>
                        <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-slate-900 dark:text-white">
                            <x-badge color="emerald">{{ $user->role->label() }}</x-badge>
                            <span class="text-xs text-slate-500 tabular-nums dark:text-slate-400">{{ $user->points }} poin</span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">Fakultas</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-900 dark:text-white">{{ $user->faculty?->name ?? 'Belum dipilih' }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">Program Studi</dt>
                        <dd class="mt-1.5 text-sm text-slate-900 dark:text-slate-200">
                            {{ $profile->studyProgram ? $profile->studyProgram->degree.' '.$profile->studyProgram->name : ($profile->prodi ?? '-') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">Angkatan</dt>
                        <dd class="mt-1.5 text-sm tabular-nums text-slate-900 dark:text-slate-200">{{ $profile->angkatan ?? '-' }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">Bio Akademik</dt>
                        <dd class="mt-1.5 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $profile->bio ?? 'Belum ada bio akademik.' }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500">LinkedIn</dt>
                        <dd class="mt-1.5 text-sm">
                            @if ($profile->linkedin_url)
                                <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-emerald-600 hover:underline dark:text-emerald-400">
                                    {{ $profile->linkedin_url }}
                                </a>
                            @else
                                <span class="text-slate-400 dark:text-slate-500">-</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </x-card>

        <x-card>
            <x-slot:header>
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">Karya Akademik Saya</h2>
                    <a href="{{ route('publications.create') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                        + Tulis Karya
                    </a>
                </div>
            </x-slot:header>

            @php($myPublications = $user->publications()->latest()->take(6)->get())
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($myPublications as $publication)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <a href="{{ route('publications.show', $publication) }}" class="truncate font-medium text-slate-900 hover:text-emerald-600 dark:text-white dark:hover:text-emerald-400">
                                {{ $publication->title }}
                            </a>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                {{ $publication->category->label() }} • {{ $publication->status->label() }}
                            </p>
                        </div>
                        <span class="shrink-0 text-xs text-slate-400 tabular-nums dark:text-slate-500">{{ $publication->views_count }} views</span>
                    </div>
                @empty
                    <p class="py-3 text-sm text-slate-500 dark:text-slate-400">Anda belum menerbitkan karya akademik.</p>
                @endforelse
            </div>
        </x-card>
    </div>
@endsection
