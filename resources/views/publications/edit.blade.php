@extends('layouts.app')

@section('title', 'Edit Karya — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Edit Publikasi</h1>
            <a href="{{ route('publications.show', $publication) }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400">
                ← Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('publications.update', $publication) }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Judul Karya</label>
                <input id="title" type="text" name="title" value="{{ old('title', $publication->title) }}" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('title') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kategori</label>
                    <select id="category" name="category" required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(old('category', $publication->category->value) === $category->value)>
                                {{ $category->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('category') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
                    <select id="status" name="status" required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $publication->status->value) === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <span class="block text-sm font-medium text-slate-700 dark:text-slate-300">Topik Mata Kuliah</span>
                @php($selectedTopics = old('topics', $publication->topics->pluck('id')->all()))
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($topics as $topic)
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:border-emerald-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            <input type="checkbox" name="topics[]" value="{{ $topic->id }}"
                                @checked(in_array($topic->id, $selectedTopics))
                                class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 dark:border-slate-600 dark:bg-slate-700">
                            <span>{{ $topic->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Isi Materi (Markdown)</label>
                <textarea id="body" name="body" rows="9" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 p-3.5 font-mono text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('body', $publication->body) }}</textarea>
                @error('body') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-4 text-center transition hover:border-emerald-400 dark:border-slate-700 dark:bg-slate-800/40 dark:hover:border-emerald-600">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Ganti Sampul (Opsional)</span>
                    <span id="cover-edit-name" class="mt-1 text-[11px] text-slate-400 dark:text-slate-500">Pilih file gambar...</span>
                    <input id="cover" type="file" name="cover" accept="image/png,image/jpeg" class="sr-only"
                        onchange="document.getElementById('cover-edit-name').textContent = this.files[0]?.name ?? 'Pilih file gambar...'">
                    @error('cover') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </label>

                <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-4 text-center transition hover:border-emerald-400 dark:border-slate-700 dark:bg-slate-800/40 dark:hover:border-emerald-600">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Ganti Lampiran Privat (Opsional)</span>
                    <span id="doc-edit-name" class="mt-1 text-[11px] text-slate-400 dark:text-slate-500">Pilih file PDF/ZIP...</span>
                    <input id="document" type="file" name="document" accept=".pdf,.zip" class="sr-only"
                        onchange="document.getElementById('doc-edit-name').textContent = this.files[0]?.name ?? 'Pilih file PDF/ZIP...'">
                    @error('document') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </label>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                <a href="{{ route('publications.show', $publication) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">Batal</a>
                <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Perbarui Publikasi
                </button>
            </div>
        </form>
    </x-card>
@endsection
