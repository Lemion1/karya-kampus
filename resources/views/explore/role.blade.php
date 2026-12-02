@extends('layouts.app')

@section('title', 'Direktori '.$role->label().' — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Civitas Akademika</span>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-white">Direktori {{ $role->label() }}</h1>
        </div>
        <a href="{{ route('explore.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
            ← Kembali ke Jelajah
        </a>
    </div>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($contributors as $contributor)
            <x-card padding="p-5" class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                        {{ mb_strtoupper(mb_substr($contributor->name, 0, 2)) }}
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-slate-900 dark:text-white">{{ $contributor->name }}</h2>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $contributor->faculty?->name ?? 'Fakultas belum diatur' }}</p>
                    </div>
                </div>
                <a href="{{ route('contributors.by-id', $contributor->id) }}"
                    class="shrink-0 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50 dark:border-slate-700 dark:text-emerald-400 dark:hover:bg-slate-800">
                    Lihat Karya
                </a>
            </x-card>
        @empty
            <div class="col-span-full">
                <x-empty-state title="Belum ada kontributor" description="Belum ada anggota terdaftar pada kategori peran ini." />
            </div>
        @endforelse
    </div>
@endsection
