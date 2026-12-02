@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                @isset($contributor)
                    Karya oleh {{ $contributor->name }}
                @elseif(isset($archiveLabel))
                    Arsip Publikasi: {{ $archiveLabel }}
                @else
                    Jelajah Repositori Kampus
                @endisset
            </h1>
            <p class="text-sm text-slate-500">Temukan catatan kuliah, modul praktikum, dan karya mahasiswa berdasarkan kategori.</p>
        </div>
    </div>

    <div class="mt-5 flex flex-wrap gap-2">
        @foreach ($categories as $cat)
            <a href="{{ route('categories.show', $cat) }}"
                class="rounded-full border border-indigo-200 bg-indigo-50 px-3.5 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                {{ $cat->label() }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($publications as $publication)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <span class="inline-block rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                    {{ $publication->category->label() }}
                </span>
                <h2 class="mt-3 text-base font-semibold text-slate-900">
                    <a href="{{ route('publications.show', $publication) }}" class="hover:text-indigo-600">
                        {{ $publication->title }}
                    </a>
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Kontributor:
                    <a href="{{ route('contributors.publications.show', ['contributor' => $publication->user, 'publication' => $publication]) }}"
                        class="font-medium text-indigo-600 hover:underline">
                        {{ $publication->user->name }}
                    </a>
                </p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada publikasi ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $publications->links() }}
    </div>
@endsection
