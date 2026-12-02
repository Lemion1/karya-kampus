@extends('layouts.app')

@section('title', 'Profil Akademik — KaryaKampus')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                @if ($user->avatar_path)
                    <img src="{{ Storage::disk('public')->url($user->avatar_path) }}" alt="{{ $user->name }}"
                        class="h-16 w-16 rounded-full object-cover ring-2 ring-indigo-100">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-xl font-bold text-indigo-700">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                    </div>
                @endif

                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500">{{ $user->email }} • {{ $user->phone ?? '-' }}</p>
                </div>
            </div>

            <a href="{{ route('profile.edit') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Edit Profil
            </a>
        </div>

        <dl class="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Peran & Status</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">
                    {{ $user->role->label() }}
                    @if ($user->is_verified_member)
                        <span class="ml-2 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">Terverifikasi</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Fakultas</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $user->faculty?->name ?? 'Belum dipilih' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Program Studi</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $profile->prodi ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Angkatan</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $profile->angkatan ?? '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Bio Akademik</dt>
                <dd class="mt-1 text-sm text-slate-700">{{ $profile->bio ?? 'Belum ada bio akademik.' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">LinkedIn</dt>
                <dd class="mt-1 text-sm text-indigo-600">
                    @if ($profile->linkedin_url)
                        <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="hover:underline">
                            {{ $profile->linkedin_url }}
                        </a>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
@endsection
