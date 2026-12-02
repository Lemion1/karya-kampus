@extends('layouts.guest')

@section('title', 'Verifikasi Email — KaryaKampus')

@section('content')
    <h1 class="text-xl font-bold text-slate-900">Verifikasi Alamat Email</h1>
    <p class="mt-2 text-sm text-slate-600">
        Terima kasih telah mendaftar! Silakan klik tautan verifikasi yang telah kami kirimkan ke email Anda.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Kirim Ulang Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Keluar
            </button>
        </form>
    </div>
@endsection
