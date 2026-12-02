@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi — KaryaKampus')

@section('content')
    <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Lupa Kata Sandi</h1>
    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Masukkan email Anda untuk menerima tautan reset kata sandi.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                placeholder="nama@karyakampus.test"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-400">
            @error('email')
                <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
            Kirim Tautan Reset
        </button>
    </form>
@endsection
