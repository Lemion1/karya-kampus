<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <div>
            &copy; {{ date('Y') }} KaryaKampus — Portal Akademik Kampus.
            @production
                <span class="ml-2 rounded bg-emerald-50 px-2 py-0.5 text-emerald-700">Production</span>
            @endproduction
            @env('local')
                <span class="ml-2 rounded bg-amber-50 px-2 py-0.5 text-amber-700">Local Dev</span>
            @endenv
            @disk('local')
                <span class="ml-2 rounded bg-slate-100 px-2 py-0.5 text-slate-600">Disk: Local</span>
            @enddisk
        </div>

        <div class="text-slate-400">
            @verbatim
                Format template variabel: {{ judul_karya }}
            @endverbatim
        </div>
    </div>
</footer>
