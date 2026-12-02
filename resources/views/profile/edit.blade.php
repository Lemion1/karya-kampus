@extends('layouts.app')

@section('title', 'Edit Profil Akademik — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-2xl" padding="p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">Edit Profil Akademik</h1>
            <a href="{{ route('profile.show') }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400">
                ← Kembali ke Profil
            </a>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nomor Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('phone')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="faculty_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Fakultas ({{ config('campus.short_name') }})</label>
                    <select id="faculty_id" name="faculty_id"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <option value="">-- Pilih Fakultas --</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty->id }}" @selected(old('faculty_id', $user->faculty_id) == $faculty->id)>
                                {{ $faculty->code }} — {{ $faculty->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('faculty_id')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="study_program_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Program Studi / Jurusan</label>
                    <select id="study_program_id" name="study_program_id"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach ($faculties as $faculty)
                            @if ($faculty->studyPrograms->isNotEmpty())
                                <optgroup label="{{ $faculty->code }} — {{ $faculty->name }}" data-faculty-id="{{ $faculty->id }}">
                                    @foreach ($faculty->studyPrograms as $program)
                                        <option value="{{ $program->id }}" data-faculty-id="{{ $faculty->id }}"
                                            @selected(old('study_program_id', $profile->study_program_id) == $program->id)>
                                            {{ $program->degree }} {{ $program->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                    @error('study_program_id')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="prodi" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Prodi (Opsional jika tidak ada di daftar)</label>
                    <input id="prodi" type="text" name="prodi" value="{{ old('prodi', $profile->prodi) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('prodi')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="angkatan" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Angkatan</label>
                    <input id="angkatan" type="number" name="angkatan" value="{{ old('angkatan', $profile->angkatan) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('angkatan')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="bio" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Bio Akademik</label>
                <textarea id="bio" name="bio" rows="3"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 p-3.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('bio', $profile->bio) }}</textarea>
                @error('bio')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="linkedin_url" class="block text-sm font-medium text-slate-700 dark:text-slate-300">URL LinkedIn</label>
                <input id="linkedin_url" type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" placeholder="https://linkedin.com/in/username"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('linkedin_url')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="avatar" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Foto Profil (JPG/PNG, maks 2MB)</label>
                <input id="avatar" type="file" name="avatar" accept="image/png,image/jpeg"
                    class="mt-1.5 block w-full text-xs text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100 dark:text-slate-400 dark:file:bg-emerald-950/60 dark:file:text-emerald-300">
                @error('avatar')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                <a href="{{ route('profile.show') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </x-card>
@endsection

@push('scripts')
    <script>
        (() => {
            const facultySelect = document.getElementById('faculty_id');
            const programSelect = document.getElementById('study_program_id');
            if (!facultySelect || !programSelect) return;

            const filterPrograms = () => {
                const selectedFaculty = facultySelect.value;
                programSelect.querySelectorAll('optgroup').forEach((group) => {
                    const match = !selectedFaculty || group.dataset.facultyId === selectedFaculty;
                    group.hidden = !match;
                    group.disabled = !match;
                });
            };

            facultySelect.addEventListener('change', () => {
                filterPrograms();
                const currentOption = programSelect.selectedOptions[0];
                if (currentOption && currentOption.dataset.facultyId && facultySelect.value && currentOption.dataset.facultyId !== facultySelect.value) {
                    programSelect.value = '';
                }
            });

            filterPrograms();
        })();
    </script>
@endpush
