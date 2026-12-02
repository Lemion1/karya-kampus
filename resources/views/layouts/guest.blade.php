<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'KaryaKampus'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-slate-100 px-4 py-10 text-slate-900 antialiased">
    <div class="mb-6 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-bold text-indigo-700">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-base font-bold text-white">KK</span>
            <span>KaryaKampus</span>
        </a>
        <p class="mt-1 text-sm text-slate-500">Portal Repositori Catatan, Modul, Karya & Agenda Kampus</p>
    </div>

    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @if (session('status'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
