@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <h1 class="text-2xl font-bold text-slate-900">Hubungi Pengelola Kampus</h1>
        <p class="mt-1 text-sm text-slate-500">Kirim pertanyaan, saran modul, atau laporan kendala teknis.</p>

        <form method="POST" action="{{ route('contact') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="subject" class="block text-sm font-medium text-slate-700">Subjek</label>
                <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('subject') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-slate-700">Pesan</label>
                <textarea id="message" name="message" rows="4" required
                    class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('message') }}</textarea>
                @error('message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Kirim Pesan
            </button>
        </form>
    </div>
@endsection
