@extends('layouts.app')

@section('title', 'Kebijakan Privasi — KaryaKampus')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8">
        <h1 class="text-2xl font-bold text-slate-900">Kebijakan Privasi</h1>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">
            KaryaKampus menjaga kerahasiaan data civitas akademika (email kampus, nomor telepon, dan dokumen praktikum privat). File modul yang diunggah ke penyimpanan privat hanya dapat diakses melalui tautan bertanda tangan (Signed URL).
        </p>
    </x-card>
@endsection
