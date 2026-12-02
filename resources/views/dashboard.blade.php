@extends('layouts.app')

@section('title', 'Dashboard — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, {{ $user->name }}</h1>
            <p class="text-sm text-slate-500">
                Peran: <span class="font-medium text-slate-700">{{ $user->role->label() }}</span>
                @if ($user->faculty)
                    • {{ $user->faculty->name }} ({{ $user->faculty->code }})
                @endif
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('profile.show') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Lihat Profil
            </a>
            <a href="{{ route('profile.edit') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Edit Profil
            </a>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Total Karya Saya</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $publicationsCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Karya Terbit</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $publishedCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Poin Akademik</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $user->points }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Agenda Mendatang</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $upcomingEventsCount }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-slate-900">Publikasi Terakhir Anda</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($recentPublications as $publication)
                    <div class="py-3">
                        <p class="font-medium text-slate-900">{{ $publication->title }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $publication->category->label() }} • Status: {{ $publication->status->label() }}
                        </p>
                    </div>
                @empty
                    <p class="py-3 text-sm text-slate-500">Anda belum memiliki publikasi.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-slate-900">Agenda Kampus Terdekat</h2>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($upcomingEvents as $event)
                    <div class="py-3">
                        <p class="font-medium text-slate-900">{{ $event->title }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $event->event_date->translatedFormat('d M Y, H:i') }} • {{ $event->location }}
                        </p>
                    </div>
                @empty
                    <p class="py-3 text-sm text-slate-500">Tidak ada agenda terdekat.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
