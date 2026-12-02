@extends('layouts.app')

@section('title', 'KaryaKampus — Portal Akademik Kampus')

@section('content')
    <section class="rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 px-6 py-12 text-white shadow-sm sm:px-10">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-wider">
                Platform Akademik Terintegrasi
            </span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">
                Berbagi Catatan Kuliah, Modul Praktikum, & Karya Mahasiswa
            </h1>
            <p class="mt-3 text-base text-indigo-100">
                Satu repositori terstruktur untuk mahasiswa dan dosen: temukan ringkasan materi, modul praktikum terverifikasi, hingga informasi seminar dan lomba kampus.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">
                        Gabung Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10">
                        Masuk Akun
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section class="mt-10 grid gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <h2 class="text-xl font-bold text-slate-900">Publikasi Terbaru</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @forelse ($latestPublications as $publication)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                            {{ $publication->category->label() }}
                        </span>
                        <h3 class="mt-3 text-base font-semibold text-slate-900">
                            {{ $publication->title }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Oleh {{ $publication->user->name }} • {{ $publication->published_at?->translatedFormat('d M Y') }}
                        </p>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">Belum ada publikasi terbit.</p>
                @endforelse
            </div>
        </div>

        <div>
            <h2 class="text-xl font-bold text-slate-900">Agenda Kampus Mendatang</h2>
            <div class="mt-4 space-y-3">
                @forelse ($upcomingEvents as $event)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                        <p class="text-xs font-semibold text-indigo-600">
                            {{ $event->event_date->translatedFormat('d M Y, H:i') }} WIB
                        </p>
                        <h3 class="mt-1 text-sm font-semibold text-slate-900">{{ $event->title }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $event->location }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
