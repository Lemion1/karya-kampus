@extends('layouts.app')

@section('title', 'Kebijakan Privasi — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8 sm:p-10">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Legal</span>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Kebijakan Privasi</h1>
        <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
            <p>
                KaryaKampus menjaga kerahasiaan data civitas akademika meliputi alamat email kampus, nomor telepon, dan dokumen praktikum privat.
            </p>
            <p>
                File modul yang diunggah ke penyimpanan privat (disk <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs dark:bg-slate-800">local</code>) tidak terekspos ke publik dan hanya dapat diakses melalui tautan bertanda tangan (Signed URL) yang terverifikasi.
            </p>
        </div>
    </x-card>
@endsection
