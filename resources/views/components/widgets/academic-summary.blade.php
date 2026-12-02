@props([
    'user',
    'publishedCount' => 0,
])

<x-card padding="p-5" class="bg-gradient-to-r from-indigo-50/70 to-white">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Ringkasan Akademik</p>
            <p class="mt-1 text-sm text-slate-700">
                Selamat datang kembali, <strong>{{ $user->name }}</strong>. Anda memiliki <strong>{{ $publishedCount }}</strong> karya terbit dan <strong>{{ $user->points }}</strong> poin kontribusi.
            </p>
        </div>
        <x-badge :color="$user->is_verified_member ? 'emerald' : 'amber'">
            {{ $user->is_verified_member ? 'Anggota Terverifikasi' : 'Menunggu Verifikasi' }}
        </x-badge>
    </div>
</x-card>
