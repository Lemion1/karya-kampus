@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Kategori Publikasi</span>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $category->label() }}</h1>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($publications as $publication)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="text-base font-semibold text-slate-900">
                    <a href="{{ route('publications.show', $publication) }}" class="hover:text-indigo-600">
                        {{ $publication->title }}
                    </a>
                </h2>
                <p class="mt-1 text-xs text-slate-500">Oleh {{ $publication->user->name }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada publikasi di kategori ini.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $publications->links() }}
    </div>
@endsection
