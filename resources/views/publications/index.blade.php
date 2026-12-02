@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Repositori Publikasi & Modul</h1>
        @auth
            <a href="{{ route('publications.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Unggah Karya
            </a>
        @endauth
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($publications as $publication)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                    {{ $publication->category->label() }}
                </span>
                <h2 class="mt-3 text-base font-semibold text-slate-900">
                    <a href="{{ route('publications.show', $publication) }}" class="hover:text-indigo-600">
                        {{ $publication->title }}
                    </a>
                </h2>
                <p class="mt-1 text-xs text-slate-500">Oleh {{ $publication->user->name }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada publikasi terbit.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $publications->links() }}
    </div>
@endsection
