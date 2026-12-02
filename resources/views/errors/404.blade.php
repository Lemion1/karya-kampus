@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
    <div class="mx-auto max-w-lg rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-xs">
        <p class="text-5xl font-extrabold text-indigo-600">404</p>
        <h1 class="mt-3 text-xl font-bold text-slate-900">Halaman Tidak Ditemukan</h1>
        <p class="mt-2 text-sm text-slate-500">
            Maaf, halaman <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $requestedPath ?? request()->path() }}</code> tidak tersedia di KaryaKampus.
        </p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            Kembali ke Beranda
        </a>
    </div>
@endsection
