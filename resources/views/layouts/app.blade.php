<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($metaDescription = request()->route()?->getMetadata('head.description'))
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    @if ($metaAuthor = request()->route()?->getMetadata('head.author'))
        <meta name="author" content="{{ $metaAuthor }}">
    @endif
    @if ($metaRobots = request()->route()?->getMetadata('head.robots'))
        <meta name="robots" content="{{ is_array($metaRobots) ? implode(',', $metaRobots) : $metaRobots }}">
    @endif
    <title>@yield('title', request()->route()?->getMetadata('head.title') ?? config('app.name', 'KaryaKampus'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight text-indigo-700">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white">KK</span>
                <span>KaryaKampus</span>
            </a>

            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('explore.index') }}" class="text-slate-600 hover:text-indigo-600">Jelajah</a>
                <a href="{{ route('publications.index') }}" class="text-slate-600 hover:text-indigo-600">Publikasi</a>
                <a href="{{ route('about') }}" class="text-slate-600 hover:text-indigo-600">Tentang</a>
                <a href="{{ route('contact') }}" class="text-slate-600 hover:text-indigo-600">Kontak</a>
                @auth
                    <a href="{{ route('events.index') }}" class="text-slate-600 hover:text-indigo-600">Agenda</a>
                    <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-indigo-600">Dashboard</a>
                    <a href="{{ route('profile.show') }}" class="text-slate-600 hover:text-indigo-600">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-slate-700 hover:bg-slate-100">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
