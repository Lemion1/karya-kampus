@extends('layouts.app')

@section('title', $studyProgram->degree.' '.$studyProgram->name.' — KaryaKampus')

@section('content')
    <nav class="mb-5 flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 text-xs font-medium text-slate-500 md:space-x-2 dark:text-slate-400">
            <li><a href="{{ route('home') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Beranda</a></li>
            <li><span class="mx-1 text-slate-400">/</span><a href="{{ route('explore.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Jelajah</a></li>
            @if ($studyProgram->faculty)
                <li><span class="mx-1 text-slate-400">/</span><a href="{{ route('faculties.show', $studyProgram->faculty) }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">{{ $studyProgram->faculty->code }}</a></li>
            @endif
            <li aria-current="page"><span class="mx-1 text-slate-400">/</span><span class="text-slate-700 dark:text-slate-200">{{ $studyProgram->name }}</span></li>
        </ol>
    </nav>

    <x-card padding="p-6 sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <x-badge color="emerald">{{ $studyProgram->degree }}</x-badge>
                    @if ($studyProgram->faculty)
                        <a href="{{ route('faculties.show', $studyProgram->faculty) }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">
                            {{ $studyProgram->faculty->name }} ({{ $studyProgram->faculty->code }})
                        </a>
                    @endif
                </div>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                    Program Studi {{ $studyProgram->name }}
                </h1>
            </div>

            <a href="{{ auth()->check() ? route('publications.create') : route('login') }}"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                + Tulis Karya untuk Prodi Ini
            </a>
        </div>
    </x-card>

    <section class="mt-8">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Publikasi Civitas {{ $studyProgram->name }}</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($publications as $publication)
                @include('partials.publication-card', ['publication' => $publication])
            @empty
                <div class="col-span-full">
                    <x-empty-state
                        title="Belum ada publikasi khusus prodi ini"
                        description="Jadilah dosen atau mahasiswa pertama dari prodi {{ $studyProgram->name }} yang membagikan catatan kuliah atau modul praktikum."
                        :action-href="auth()->check() ? route('publications.create') : route('register')"
                        action-label="Tulis Karya untuk Prodi Ini" />
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $publications->links() }}
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Civitas Terdaftar</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($contributors as $contributor)
                <x-card padding="p-4" class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $contributor->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $contributor->role->label() }}</p>
                    </div>
                    <a href="{{ route('contributors.by-id', $contributor->id) }}" class="shrink-0 text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
                        Lihat Karya
                    </a>
                </x-card>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada civitas terdaftar di program studi ini.</p>
            @endforelse
        </div>
    </section>
@endsection
