@extends('layouts.app')

@section('title', 'Tempat Sampah Publikasi — KaryaKampus')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Soft Deletes</span>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Tempat Sampah Publikasi</h1>
        </div>
        <a href="{{ route('publications.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline dark:text-emerald-400">
            ← Kembali ke Publikasi
        </a>
    </div>

    <div class="mt-6 space-y-3">
        @forelse ($publications as $publication)
            <x-card padding="p-5" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900 dark:text-white">{{ $publication->title }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Dihapus pada @datetime($publication->deleted_at)</p>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('publications.restore', $publication->id) }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">
                            Pulihkan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('publications.force-destroy', $publication->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-rose-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">
                            Hapus Permanen
                        </button>
                    </form>
                </div>
            </x-card>
        @empty
            <x-empty-state title="Tempat sampah kosong" description="Tidak ada publikasi yang sedang berada di tempat sampah." />
        @endforelse
    </div>

    <div class="mt-6">
        {{ $publications->links() }}
    </div>
@endsection
