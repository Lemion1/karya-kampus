@extends('layouts.app')

@section('title', 'Edit Karya — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-slate-900">Edit Publikasi</h1>
            <a href="{{ route('publications.show', $publication) }}" class="text-sm text-slate-600 hover:text-slate-900">Kembali</a>
        </div>

        <form method="POST" action="{{ route('publications.update', $publication) }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Judul Karya</label>
                <input id="title" type="text" name="title" value="{{ old('title', $publication->title) }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Kategori</label>
                    <select id="category" name="category" required
                        class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(old('category', $publication->category->value) === $category->value)>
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
                            <option value="{{ $status->value }}" @selected(old('status', $publication->status->value) === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <span class="block text-sm font-medium text-slate-700">Topik Mata Kuliah</span>
                @php($selectedTopics = old('topics', $publication->topics->pluck('id')->all()))
                <div class="mt-2 flex flex-wrap gap-3">
                    @foreach ($topics as $topic)
                        <label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-xs">
                            <input type="checkbox" name="topics[]" value="{{ $topic->id }}"
                                @checked(in_array($topic->id, $selectedTopics))
                                class="rounded border-slate-300 text-indigo-600">
                            <span>{{ $topic->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-slate-700">Isi Materi (Markdown)</label>
                <textarea id="body" name="body" rows="8" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">{{ old('body', $publication->body) }}</textarea>
                @error('body') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="cover" class="block text-sm font-medium text-slate-700">Ganti Sampul (Opsional)</label>
                    <input id="cover" type="file" name="cover" accept="image/png,image/jpeg"
                        class="mt-1 block w-full text-xs text-slate-600">
                    @error('cover') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document" class="block text-sm font-medium text-slate-700">Ganti Lampiran Privat (Opsional)</label>
                    <input id="document" type="file" name="document" accept=".pdf,.zip"
                        class="mt-1 block w-full text-xs text-slate-600">
                    @error('document') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('publications.show', $publication) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Batal</a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Perbarui Publikasi
                </button>
            </div>
        </form>
    </x-card>
@endsection
