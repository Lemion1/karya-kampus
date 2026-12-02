@props([
    'user',
    'publishedCount' => 0,
])

<x-card padding="p-5" class="border-emerald-200/70 bg-gradient-to-r from-emerald-50/60 via-white to-white dark:border-emerald-900/50 dark:from-emerald-950/30 dark:via-slate-900 dark:to-slate-900">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Ringkasan Akademik</p>
            <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">
                Selamat datang kembali, <strong class="text-slate-900 dark:text-white">{{ $user->name }}</strong>. Anda memiliki <strong class="tabular-nums text-slate-900 dark:text-white">{{ $publishedCount }}</strong> karya terbit dan <strong class="tabular-nums text-emerald-700 dark:text-emerald-400">{{ $user->points }}</strong> poin kontribusi.
            </p>
        </div>
        <x-badge :color="$user->is_verified_member ? 'emerald' : 'amber'">
            {{ $user->is_verified_member ? 'Anggota Terverifikasi' : 'Menunggu Verifikasi' }}
        </x-badge>
    </div>
</x-card>
