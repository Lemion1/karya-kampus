@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-serif text-2xl font-semibold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                @isset($contributor)
                    Karya oleh {{ $contributor->name }}
                @elseif(isset($archiveLabel))
                    Arsip Publikasi: {{ $archiveLabel }}
                @else
                    Jelajah Repositori Kampus
                @endisset
            </h1>
            <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
                Temukan catatan kuliah, modul praktikum, dan karya mahasiswa berdasarkan kategori, fakultas, atau kontributor.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('explore.role', 'dosen') }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                Direktori Dosen
            </a>
            <a href="{{ route('explore.role', 'mahasiswa') }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                Direktori Mahasiswa
            </a>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach ($categories as $cat)
            <a href="{{ route('categories.show', $cat) }}"
                class="rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-800/60 dark:bg-emerald-950/50 dark:text-emerald-300 dark:hover:bg-emerald-900/60">
                {{ $cat->label() }}
            </a>
        @endforeach
    </div>

    @if (isset($faculties) && $faculties->isNotEmpty())
        <section class="mt-8">
            <div class="flex items-baseline justify-between border-b border-slate-200/80 pb-2.5 dark:border-slate-800/80">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Direktori Fakultas {{ config('campus.name') }}
                </h2>
                <span class="font-mono text-[11px] text-slate-400 tabular-nums dark:text-slate-500">{{ $faculties->count() }} Fakultas</span>
            </div>
            <div class="grid gap-x-5 gap-y-1 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($faculties as $faculty)
                    <a href="{{ route('faculties.show', $faculty) }}"
                        class="group block border-t-2 border-transparent pt-3.5 pb-4 transition hover:border-emerald-500">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold tracking-wide text-emerald-600 dark:text-emerald-400">{{ $faculty->code }}</span>
                            <span class="font-mono text-[11px] text-slate-400 tabular-nums dark:text-slate-500">{{ $faculty->study_programs_count }} Prodi</span>
                        </div>
                        <p class="mt-1.5 line-clamp-2 text-xs font-semibold leading-snug text-slate-900 transition group-hover:text-emerald-600 dark:text-slate-100 dark:group-hover:text-emerald-400">{{ $faculty->name }}</p>
                        <p class="mt-1 text-[11px] text-slate-500 tabular-nums dark:text-slate-400">{{ $faculty->publications_count }} karya</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @each('partials.publication-card', $publications, 'publication', 'partials.empty-publications')
    </div>

    <div class="mt-8">
        {{ $publications->links() }}
    </div>
@endsection
