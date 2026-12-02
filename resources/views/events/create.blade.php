@extends('layouts.app')

@section('title', 'Buat Agenda Kampus — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-2xl" padding="p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Buat Agenda Seminar / Lomba</h1>
            <a href="{{ route('events.index') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400">
                ← Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Judul Agenda</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('title') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="location" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Lokasi</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}" required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('location') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="event_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal &amp; Waktu</label>
                    <input id="event_date" type="datetime-local" name="event_date" value="{{ old('event_date') }}" required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('event_date') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="registration_url" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tautan Pendaftaran (Opsional)</label>
                <input id="registration_url" type="url" name="registration_url" value="{{ old('registration_url') }}"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('registration_url') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Deskripsi Agenda</label>
                <textarea id="description" name="description" rows="5" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 p-3.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-4 text-center transition hover:border-emerald-400 dark:border-slate-700 dark:bg-slate-800/40">
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Poster Acara (JPG/PNG, maks 2MB)</span>
                <span id="poster-filename" class="mt-1 text-[11px] text-slate-400 dark:text-slate-500">Pilih gambar poster...</span>
                <input id="poster" type="file" name="poster" accept="image/png,image/jpeg" class="sr-only"
                    onchange="document.getElementById('poster-filename').textContent = this.files[0]?.name ?? 'Pilih gambar poster...'">
                @error('poster') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </label>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                <a href="{{ route('events.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">Batal</a>
                <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Simpan Agenda
                </button>
            </div>
        </form>
    </x-card>
@endsection
