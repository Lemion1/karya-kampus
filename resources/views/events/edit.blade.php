@extends('layouts.app')

@section('title', 'Edit Agenda — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-2xl" padding="p-8">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-slate-900">Edit Agenda Kampus</h1>
            <a href="{{ route('events.show', $event) }}" class="text-sm text-slate-600 hover:text-slate-900">Kembali</a>
        </div>

        <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Judul Agenda</label>
                <input id="title" type="text" name="title" value="{{ old('title', $event->title) }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="location" class="block text-sm font-medium text-slate-700">Lokasi</label>
                    <input id="location" type="text" name="location" value="{{ old('location', $event->location) }}" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('location') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="event_date" class="block text-sm font-medium text-slate-700">Tanggal &amp; Waktu</label>
                    <input id="event_date" type="datetime-local" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('event_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="registration_url" class="block text-sm font-medium text-slate-700">Tautan Pendaftaran (Opsional)</label>
                <input id="registration_url" type="url" name="registration_url" value="{{ old('registration_url', $event->registration_url) }}"
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('registration_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi Agenda</label>
                <textarea id="description" name="description" rows="5" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $event->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="poster" class="block text-sm font-medium text-slate-700">Ganti Poster Acara (Opsional)</label>
                <input id="poster" type="file" name="poster" accept="image/png,image/jpeg"
                    class="mt-1 block w-full text-xs text-slate-600">
                @error('poster') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('events.show', $event) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Batal</a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Perbarui Agenda
                </button>
            </div>
        </form>
    </x-card>
@endsection
