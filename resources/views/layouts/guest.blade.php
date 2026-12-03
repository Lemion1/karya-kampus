<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => request()->cookie('theme') === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'KaryaKampus'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="mx-auto grid min-h-screen max-w-6xl items-center gap-8 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
        {{-- Left Editorial Campus Panel (Desktop) --}}
        <aside class="relative hidden overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white via-slate-50/80 to-emerald-50/40 p-10 shadow-xs lg:col-span-6 lg:flex lg:min-h-[540px] lg:flex-col lg:justify-between dark:border-slate-800/90 dark:from-slate-900 dark:via-slate-900 dark:to-slate-950">
            <div class="pointer-events-none absolute inset-0 opacity-[0.4] dark:opacity-[0.16]"
                style="background-image: linear-gradient(to right, rgba(148, 163, 184, 0.25) 1px, transparent 1px), linear-gradient(to bottom, rgba(148, 163, 184, 0.25) 1px, transparent 1px); background-size: 32px 32px; mask-image: radial-gradient(ellipse 85% 85% at 70% 35%, black 30%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 85% 85% at 70% 35%, black 30%, transparent 100%);"></div>
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl dark:bg-emerald-500/15"></div>
            <div class="pointer-events-none absolute -bottom-20 left-1/4 h-64 w-64 rounded-full bg-teal-300/15 blur-3xl dark:bg-teal-500/10"></div>
            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-emerald-400/50 to-transparent"></div>

            <div class="relative">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-slate-900 dark:text-white">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-sm font-bold text-white shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </span>
                    <span>KaryaKampus</span>
                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">{{ config('campus.short_name', 'UNRI') }}</span>
                </a>
            </div>

            <div class="relative my-auto py-8">
                <h2 class="font-serif text-3xl font-semibold leading-tight tracking-tight text-slate-900 dark:text-white">
                    Satu repositori akademik untuk seluruh civitas
                    <span class="italic text-emerald-600 dark:text-emerald-400">{{ config('campus.name', 'Universitas Riau') }}</span>.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    Akses modul praktikum terverifikasi, arsip catatan kuliah lintas fakultas, diskusi ilmiah, serta agenda seminar kampus dalam satu portal terpadu.
                </p>
            </div>

            <div class="relative flex items-center justify-between border-t border-slate-200/80 pt-5 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                <span>10 Fakultas · 62 Program Studi</span>
                <span class="font-mono text-[11px] text-emerald-600 dark:text-emerald-400">Signed PDF · Markdown</span>
            </div>
        </aside>

        {{-- Right Auth Form Column --}}
        <div class="mx-auto w-full max-w-md lg:col-span-6">
            <div class="mb-6 text-center lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-sm font-bold text-white shadow-xs">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </span>
                    <span>KaryaKampus</span>
                </a>
                <p class="mt-1.5 text-xs font-medium text-slate-500 dark:text-slate-400">
                    Portal Repositori Catatan, Modul, Karya &amp; Agenda Kampus
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-6 shadow-sm backdrop-blur-md sm:p-8 dark:border-slate-800 dark:bg-slate-900/80">
                @session('status')
                    <x-alert type="success" class="mb-5">
                        {{ $value }}
                    </x-alert>
                @endsession

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
