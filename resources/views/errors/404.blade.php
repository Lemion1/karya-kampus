@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
    <x-card class="mx-auto max-w-lg text-center" padding="p-10">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
        </div>
        <p class="mt-4 text-sm font-bold tracking-widest text-emerald-600 uppercase tabular-nums dark:text-emerald-400">Error 404</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Halaman Tidak Ditemukan</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            Maaf, halaman <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $requestedPath ?? request()->path() }}</code> tidak tersedia di KaryaKampus.
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Kembali ke Beranda
            </a>
            <a href="{{ route('explore.index') }}" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                Jelajah Karya
            </a>
        </div>
    </x-card>
@endsection
