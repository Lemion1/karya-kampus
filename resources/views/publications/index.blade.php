@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Repositori Publikasi &amp; Modul</h1>
        @auth
            <div class="flex gap-2">
                <a href="{{ route('publications.trash') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Tempat Sampah
                </a>
                <a href="{{ route('publications.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    + Unggah Karya
                </a>
            </div>
        @endauth
    </div>

    <form id="publication-filter-form" method="GET" action="{{ route('publications.index') }}" class="mt-6 flex flex-wrap items-center gap-3">
        <input id="publication-search-input" type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul catatan atau modul..."
            @readonly(false)
            class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">

        <select id="publication-category-select" name="category" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Semua Kategori</option>
            @foreach (\App\Enums\PublicationCategory::cases() as $category)
                <option value="{{ $category->value }}" @selected(request('category') === $category->value)>
                    {{ $category->label() }}
                </option>
            @endforeach
        </select>

        <button type="submit" @disabled(false)
            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            Filter
        </button>
    </form>

    <div id="publication-list-container">
    @fragment('publication-list')
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($publications as $publication)
                <article @class([
                    'rounded-xl border bg-white p-5 shadow-xs transition',
                    'border-indigo-200 ring-1 ring-indigo-100' => $loop->first,
                    'border-slate-200' => ! $loop->first,
                ]) @style(['border-left-width: 4px' => $loop->first])>
                    <div class="flex items-center justify-between gap-2">
                        <x-badge color="indigo">{{ $publication->category->label() }}</x-badge>
                        <span class="text-xs text-slate-400">#{{ $loop->iteration }}</span>
                    </div>

                    <h2 class="mt-3 text-base font-semibold text-slate-900">
                        <a href="{{ route('publications.show', $publication) }}" class="hover:text-indigo-600">
                            {{ $publication->title }}
                        </a>
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Oleh {{ $publication->user->name }} • @datetime($publication->published_at)
                    </p>
                </article>
            @empty
                @unless(request()->filled('q'))
                    <p class="text-sm text-slate-500">Belum ada publikasi terbit.</p>
                @else
                    <p class="text-sm text-slate-500">Tidak ada publikasi yang cocok dengan kata kunci.</p>
                @endunless
            @endforelse
        </div>

        <div class="mt-6">
            {{ $publications->links() }}
        </div>
    @endfragment
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('publication-filter-form');
            const input = document.getElementById('publication-search-input');
            const select = document.getElementById('publication-category-select');
            const container = document.getElementById('publication-list-container');
            if (!form || !container) return;

            let timer;
            const loadFragment = async () => {
                const params = new URLSearchParams(new FormData(form));
                params.set('fragment', '1');
                const res = await fetch(`${form.action}?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (res.ok) {
                    container.innerHTML = await res.text();
                }
            };

            input?.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(loadFragment, 250);
            });
            select?.addEventListener('change', loadFragment);
        })();
    </script>
@endpush
