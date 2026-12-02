@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900">Direktori {{ $role->label() }}</h1>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($contributors as $contributor)
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="font-semibold text-slate-900">{{ $contributor->name }}</h2>
                <p class="text-xs text-slate-500">{{ $contributor->faculty?->name ?? '-' }}</p>
                <a href="{{ route('contributors.by-id', $contributor->id) }}" class="mt-3 inline-block text-xs font-semibold text-indigo-600 hover:underline">
                    Lihat Karya
                </a>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada kontributor.</p>
        @endforelse
    </div>
@endsection
