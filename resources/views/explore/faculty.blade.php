@extends('layouts.app')

@section('title', $faculty->name.' ('.$faculty->code.') — KaryaKampus')

@section('content')
    <nav class="mb-5 flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 text-xs font-medium text-slate-500 md:space-x-2 dark:text-slate-400">
            <li><a href="{{ route('home') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Beranda</a></li>
            <li><span class="mx-1 text-slate-400">/</span><a href="{{ route('explore.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Jelajah</a></li>
            <li aria-current="page"><span class="mx-1 text-slate-400">/</span><span class="text-slate-700 dark:text-slate-200">{{ $faculty->code }}</span></li>
        </ol>
    </nav>

    <x-card padding="p-6 sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2.5">
                    <x-badge color="emerald">{{ $faculty->code }}</x-badge>
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ config('campus.name') }}</span>
                </div>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                    {{ $faculty->name }}
                </h1>
            </div>

            <div class="flex gap-4 text-center">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-800/50">
                    <p class="text-lg font-bold text-slate-900 tabular-nums dark:text-white">{{ $faculty->studyPrograms->count() }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Program Studi</p>
                </div>
                <div class="rounded-xl border border-slate-200/80 bg-slate-50 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-800/50">
                    <p class="text-lg font-bold text-emerald-600 tabular-nums dark:text-emerald-400">{{ $publications->total() }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Karya Terbit</p>
                </div>
            </div>
        </div>

        <div class="mt-6 border-t border-slate-100 pt-5 dark:border-slate-800">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                Program Studi &amp; Jurusan
            </h2>
            <div class="mt-3 flex flex-wrap gap-2">
                @forelse ($faculty->studyPrograms as $program)
                    <a href="{{ route('study-programs.show', $program) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-emerald-700 dark:hover:text-emerald-300">
                        <span class="rounded bg-white px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-slate-900 dark:text-emerald-400">{{ $program->degree }}</span>
                        <span>{{ $program->name }}</span>
                    </a>
                @empty
                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada program studi terdaftar.</p>
                @endforelse
            </div>
        </div>
    </x-card>

    <section class="mt-8">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Karya Akademik {{ $faculty->code }}</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @each('partials.publication-card', $publications, 'publication', 'partials.empty-publications')
        </div>
        <div class="mt-6">
            {{ $publications->links() }}
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Dosen &amp; Mahasiswa Kontributor</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($faculty->users as $contributor)
                <x-card padding="p-4" class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                            {{ mb_strtoupper(mb_substr($contributor->name, 0, 2)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $contributor->name }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                                {{ $contributor->role->label() }}
                                @if ($contributor->profile?->studyProgram)
                                    • {{ $contributor->profile->studyProgram->degree }} {{ $contributor->profile->studyProgram->name }}
                                @elseif ($contributor->profile?->prodi)
                                    • {{ $contributor->profile->prodi }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('contributors.by-id', $contributor->id) }}"
                        class="shrink-0 text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                        Profil Karya
                    </a>
                </x-card>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada kontributor terdaftar di fakultas ini.</p>
            @endforelse
        </div>
    </section>
@endsection
