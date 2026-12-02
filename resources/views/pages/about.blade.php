@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <x-card padding="p-8 sm:p-10">
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                {{ config('campus.name') }} ({{ config('campus.short_name') }})
            </span>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">Tentang KaryaKampus</h1>
            <p class="mt-3 text-base leading-relaxed text-slate-600 dark:text-slate-300">
                {{ config('campus.tagline') }}. Platform ini menghubungkan mahasiswa dan dosen lintas 10 fakultas di {{ config('campus.name') }} untuk berbagi catatan kuliah, modul praktikum, ringkasan jurnal, karya mahasiswa, serta agenda seminar dan lomba ilmiah.
            </p>

            <div class="mt-6 rounded-xl border border-slate-200/80 bg-slate-50 p-4 text-xs text-slate-600 dark:border-slate-800 dark:bg-slate-800/40 dark:text-slate-300">
                <p class="font-semibold text-slate-900 dark:text-white">Lokasi &amp; Area Kampus {{ config('campus.short_name') }}</p>
                <p class="mt-1">{{ config('campus.address') }}</p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (config('campus.campuses', []) as $campus)
                        <x-badge color="slate">{{ $campus }}</x-badge>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-800/50">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814" />
                        </svg>
                    </div>
                    <h2 class="mt-3 text-base font-semibold text-slate-900 dark:text-white">Untuk Mahasiswa</h2>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Akses modul terstruktur, dokumentasi proyek, diskusi akademik real-time, serta sistem apresiasi poin kontribusi.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-800/50">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h2 class="mt-3 text-base font-semibold text-slate-900 dark:text-white">Untuk Dosen</h2>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Bagikan modul praktikum resmi dengan unduhan aman berbasis Signed URL dan publikasikan agenda seminar atau kompetisi.
                    </p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
