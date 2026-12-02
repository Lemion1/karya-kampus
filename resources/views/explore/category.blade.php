@extends('layouts.app')

@section('title', $category->label().' — KaryaKampus')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Kategori Publikasi</span>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-white">{{ $category->label() }}</h1>
        </div>
        <a href="{{ route('explore.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
            ← Semua Kategori
        </a>
    </div>

    <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @each('partials.publication-card', $publications, 'publication', 'partials.empty-publications')
    </div>

    <div class="mt-8">
        {{ $publications->links() }}
    </div>
@endsection
