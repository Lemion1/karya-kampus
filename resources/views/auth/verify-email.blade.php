@extends('layouts.guest')

@section('title', 'Verifikasi Email — KaryaKampus')

@section('content')
    <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Verifikasi Alamat Email</h1>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
        Terima kasih telah mendaftar! Silakan klik tautan verifikasi yang telah kami kirimkan ke email Anda.
    </p>

    @if (session('status') === 'verification-link-sent')
        <x-alert type="success" class="mt-4">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </x-alert>
    @endif

    <div class="mt-6 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Kirim Ulang Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                Keluar
            </button>
        </form>
    </div>
@endsection
