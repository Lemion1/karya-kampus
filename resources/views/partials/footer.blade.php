<footer class="mt-20 border-t border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                @includeFirst(['partials.brand-custom', 'partials.brand-fallback'])
                <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                    {{ config('campus.tagline', 'Repositori akademik terstruktur Universitas Riau.') }}
                </p>
                <p class="mt-2 max-w-md text-xs text-slate-400 dark:text-slate-500">
                    {{ config('campus.address') }} •
                    <a href="{{ config('campus.website') }}" target="_blank" rel="noopener noreferrer" class="text-emerald-600 hover:underline dark:text-emerald-400">
                        {{ config('campus.short_name') }}
                    </a>
                </p>
                <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] font-medium">
                    @production
                        <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">Production</span>
                    @endproduction
                    @env('local')
                        <span class="rounded-md bg-amber-50 px-2 py-0.5 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">Local Dev</span>
                    @endenv
                    @disk('local')
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-slate-600 dark:bg-slate-800 dark:text-slate-300">Disk: Local</span>
                    @enddisk
                </div>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-900 dark:text-slate-100">Navigasi Cepat</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('explore.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Jelajah Karya</a></li>
                    <li><a href="{{ route('publications.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Repositori Publikasi</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Tentang Platform</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Kontak Pengelola</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-900 dark:text-slate-100">Legal &amp; API</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('privacy') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Ketentuan Penggunaan</a></li>
                    <li><a href="{{ route('export.publications.stream-json') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Ekspor JSON Stream</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-3 border-t border-slate-100 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center dark:border-slate-800 dark:text-slate-400">
            <p>&copy; {{ date('Y') }} KaryaKampus. Dibangun dengan Laravel 13, Tailwind CSS, &amp; Flowbite.</p>
            <p class="text-slate-400 dark:text-slate-500">
                @verbatim
                    Format template variabel: {{ judul_karya }}
                @endverbatim
            </p>
        </div>
    </div>
</footer>
