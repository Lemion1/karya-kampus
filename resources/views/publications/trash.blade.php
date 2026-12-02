@extends('layouts.app')

@section('title', 'Tempat Sampah Publikasi — KaryaKampus')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Tempat Sampah Publikasi</h1>
        <a href="{{ route('publications.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">← Kembali ke Publikasi</a>
    </div>

    <div class="mt-6 space-y-3">
        @forelse ($publications as $publication)
            <x-card padding="p-5" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">{{ $publication->title }}</h2>
                    <p class="text-xs text-slate-500">Dihapus pada @datetime($publication->deleted_at)</p>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('publications.restore', $publication->id) }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                            Pulihkan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('publications.force-destroy', $publication->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                            Hapus Permanen
                        </button>
                    </form>
                </div>
            </x-card>
        @empty
            <p class="text-sm text-slate-500">Tempat sampah kosong.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $publications->links() }}
    </div>
@endsection
