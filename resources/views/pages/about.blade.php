@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <h1 class="text-2xl font-bold text-slate-900">Tentang KaryaKampus</h1>
        <p class="mt-3 text-slate-600">
            KaryaKampus adalah portal repositori akademik kampus untuk berbagi catatan kuliah, modul praktikum, ringkasan jurnal, karya mahasiswa, serta agenda seminar dan lomba ilmiah.
        </p>
        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl bg-slate-50 p-4">
                <h2 class="font-semibold text-slate-900">Untuk Mahasiswa</h2>
                <p class="mt-1 text-sm text-slate-600">Akses modul terstruktur, dokumentasi proyek, dan forum diskusi mata kuliah.</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <h2 class="font-semibold text-slate-900">Untuk Dosen</h2>
                <p class="mt-1 text-sm text-slate-600">Bagikan modul praktikum resmi dan publikasikan agenda seminar atau kompetisi.</p>
            </div>
        </div>
    </div>
@endsection
