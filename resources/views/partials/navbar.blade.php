<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        @includeFirst(['partials.brand-custom', 'partials.brand-fallback'])

        <x-nav-menu color="indigo">
            <x-nav-item :href="route('explore.index')" :active="request()->routeIs('explore.*')">Jelajah</x-nav-item>
            <x-nav-item :href="route('publications.index')" :active="request()->routeIs('publications.*')">Publikasi</x-nav-item>
            <x-nav-item :href="route('about')" :active="request()->routeIs('about')">Tentang</x-nav-item>
            <x-nav-item :href="route('contact')" :active="request()->routeIs('contact')">Kontak</x-nav-item>

            @auth
                <x-nav-item :href="route('events.index')" :active="request()->routeIs('events.*')">Agenda</x-nav-item>
                <x-nav-item :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-item>
                @can('access-admin')
                    <x-nav-item :href="route('admin.analytics')" :active="request()->routeIs('admin.analytics')">Analitik</x-nav-item>
                @endcan
                <x-nav-item :href="route('profile.show')" :active="request()->routeIs('profile.*')">Profil</x-nav-item>

                @php($unreadNotifications = auth()->user()->unreadNotifications()->take(5)->get())
                <div class="relative" id="notification-dropdown">
                    <button type="button" id="notification-bell-btn"
                        class="relative rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs text-slate-700 hover:bg-slate-100">
                        🔔
                        <span id="notification-badge" @class([
                            'ml-1 rounded-full bg-rose-600 px-1.5 py-0.5 text-[10px] font-bold text-white',
                            'hidden' => $unreadNotifications->isEmpty(),
                        ])>{{ $unreadNotifications->count() }}</span>
                    </button>

                    <div id="notification-panel" class="hidden absolute right-0 z-50 mt-2 w-80 rounded-xl border border-slate-200 bg-white p-3 shadow-lg">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                            <span class="text-xs font-semibold text-slate-800">Notifikasi</span>
                            <button type="button" id="mark-all-read-btn" data-url="{{ route('notifications.read-all') }}"
                                class="text-[11px] font-medium text-indigo-600 hover:underline">
                                Tandai semua dibaca
                            </button>
                        </div>
                        <ul id="notification-items" class="mt-2 max-h-60 space-y-2 overflow-y-auto text-xs">
                            @forelse ($unreadNotifications as $notification)
                                <li class="rounded-lg bg-slate-50 p-2">
                                    <a href="{{ $notification->data['url'] ?? '#' }}" class="block font-medium text-slate-800 hover:text-indigo-600">
                                        {{ $notification->data['commenter_name'] ?? 'Civitas' }} mengomentari "{{ $notification->data['target_title'] ?? '' }}"
                                    </a>
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $notification->data['excerpt'] ?? '' }}</p>
                                </li>
                            @empty
                                <li class="py-2 text-center text-slate-400">Tidak ada notifikasi baru.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-slate-700 hover:bg-slate-100">
                        Keluar
                    </button>
                </form>
            @endauth

            @guest
                <x-nav-item :href="route('login')" :active="request()->routeIs('login')">Masuk</x-nav-item>
                <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                    Daftar
                </a>
            @endguest

            <form method="POST" action="{{ route('theme.toggle') }}">
                @csrf
                <button type="submit" title="Ganti Tema" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs text-slate-600 hover:bg-slate-100">
                    {{ request()->cookie('theme') === 'dark' ? '☀️' : '🌙' }}
                </button>
            </form>
        </x-nav-menu>
    </div>
</header>

@auth
    @push('scripts')
        @once
            <script>
                (() => {
                    const bellBtn = document.getElementById('notification-bell-btn');
                    const panel = document.getElementById('notification-panel');
                    const markAllBtn = document.getElementById('mark-all-read-btn');
                    const badge = document.getElementById('notification-badge');
                    const items = document.getElementById('notification-items');
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                    bellBtn?.addEventListener('click', () => panel?.classList.toggle('hidden'));

                    markAllBtn?.addEventListener('click', async () => {
                        const res = await fetch(markAllBtn.dataset.url, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                        });
                        if (res.ok) {
                            badge?.classList.add('hidden');
                            if (items) {
                                items.innerHTML = '<li class="py-2 text-center text-slate-400">Semua notifikasi telah dibaca.</li>';
                            }
                        }
                    });
                })();
            </script>
        @endonce
    @endpush
@endauth
