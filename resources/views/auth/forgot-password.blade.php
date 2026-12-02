@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi — KaryaKampus')

@section('content')
    <h1 class="text-xl font-bold text-slate-900">Lupa Kata Sandi</h1>
    <p class="mt-1 text-sm text-slate-500">Masukkan email Anda untuk menerima tautan reset kata sandi.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            Kirim Tautan Reset
        </button>
    </form>
@endsection
