@extends('layouts.app')

@section('title', 'Unggah Karya Baru — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-slate-900">Unggah Catatan / Modul / Karya</h1>
            <a href="{{ route('publications.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Kembali</a>
        </div>

        <form method="POST" action="{{ route('publications.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Judul Karya</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Kategori</label>
                    <select id="category" name="category" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(old('category') === $category->value)>
                                {{ $category->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                    <select id="status" name="status" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'published') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <span class="block text-sm font-medium text-slate-700">Topik Mata Kuliah</span>
                <div class="mt-2 flex flex-wrap gap-3">
                    @foreach ($topics as $topic)
                        <label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-xs">
                            <input type="checkbox" name="topics[]" value="{{ $topic->id }}"
                                @checked(in_array($topic->id, old('topics', [])))
                                class="rounded border-slate-300 text-indigo-600">
                            <span>{{ $topic->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('topics') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-slate-700">Isi Materi (Mendukung Markdown)</label>
                <textarea id="body" name="body" rows="8" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">{{ old('body') }}</textarea>
                @error('body') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="cover" class="block text-sm font-medium text-slate-700">Sampul Gambar (JPG/PNG, maks 2MB)</label>
                    <input id="cover" type="file" name="cover" accept="image/png,image/jpeg"
                        class="mt-1 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:font-semibold file:text-indigo-700">
                    @error('cover') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document" class="block text-sm font-medium text-slate-700">Lampiran Modul Privat (PDF/ZIP, maks 5MB)</label>
                    <input id="document" type="file" name="document" accept=".pdf,.zip"
                        class="mt-1 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:font-semibold file:text-emerald-700">
                    @error('document') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('publications.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Batal</a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Simpan Publikasi
                </button>
            </div>
        </form>
    </x-card>
@endsection
