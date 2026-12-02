@extends('layouts.app')

@section('title', 'Ketentuan Penggunaan — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8 sm:p-10">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Legal</span>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Ketentuan Penggunaan</h1>
        <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
            <p>
                Setiap catatan kuliah, modul praktikum, dan karya mahasiswa yang dibagikan di KaryaKampus wajib mematuhi etika akademik, mencantumkan sumber rujukan yang valid, dan bebas dari pelanggaran hak cipta.
            </p>
            <p>
                Administrator kampus berhak menonaktifkan akun atau mengarsipkan publikasi yang melanggar pedoman akademik civitas.
            </p>
        </div>
    </x-card>
@endsection
