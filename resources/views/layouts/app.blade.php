<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => request()->cookie('theme') === 'dark'])>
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased transition-colors duration-150 dark:bg-slate-950 dark:text-slate-100">
    @include('partials.navbar')

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        @hasSection('subtitle')
            <p class="mb-5 text-sm text-slate-500 dark:text-slate-400">@yield('subtitle')</p>
        @endif

        @auth
            @includeIf('partials.announcements')
        @else
            @includeIf('partials.guest-banner')
        @endauth

        @session('status')
            <x-alert type="success" class="mb-6">
                {{ $value }}
            </x-alert>
        @endsession

        @yield('content')
    </main>

    @include('partials.footer')

    @hasStack('scripts')
        @stack('scripts')
    @endif
</body>
</html>
