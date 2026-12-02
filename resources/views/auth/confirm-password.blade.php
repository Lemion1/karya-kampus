@extends('layouts.guest')

@section('title', 'Konfirmasi Kata Sandi — KaryaKampus')

@section('content')
    <h1 class="text-xl font-bold text-slate-900">Konfirmasi Kata Sandi</h1>
    <p class="mt-1 text-sm text-slate-500">Area ini dilindungi. Masukkan kata sandi Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            Konfirmasi
        </button>
    </form>
@endsection
