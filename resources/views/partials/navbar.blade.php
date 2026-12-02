<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/95">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        @includeFirst(['partials.brand-custom', 'partials.brand-fallback'])

        <div class="flex items-center gap-2 md:order-2">
            <form method="POST" action="{{ route('theme.toggle') }}">
                @csrf
                <button type="submit" title="Ganti Tema Tampilan" aria-label="Ganti Tema Tampilan"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white">
                    @if (request()->cookie('theme') === 'dark')
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                    @endif
                </button>
            </form>

            @auth
                @php($unreadNotifications = auth()->user()->unreadNotifications()->take(5)->get())
                <div class="relative" id="notification-dropdown">
                    <button type="button" id="notification-bell-btn" data-dropdown-toggle="notification-panel" aria-label="Notifikasi"
                        class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        <span id="notification-badge" @class([
                            'absolute -top-1 -right-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white tabular-nums',
                            'hidden' => $unreadNotifications->isEmpty(),
                        ])>{{ $unreadNotifications->count() }}</span>
                    </button>

                    <div id="notification-panel" class="z-50 hidden w-80 divide-y divide-slate-100 rounded-xl border border-slate-200 bg-white p-3 shadow-lg dark:divide-slate-800 dark:border-slate-700 dark:bg-slate-900">
                        <div class="flex items-center justify-between pb-2">
                            <span class="text-xs font-semibold text-slate-900 dark:text-slate-100">Notifikasi</span>
                            <button type="button" id="mark-all-read-btn" data-url="{{ route('notifications.read-all') }}"
                                class="text-[11px] font-medium text-emerald-600 hover:underline dark:text-emerald-400">
                                Tandai semua dibaca
                            </button>
                        </div>
                        <ul id="notification-items" class="mt-2 max-h-60 space-y-1.5 overflow-y-auto pt-2 text-xs">
                            @forelse ($unreadNotifications as $notification)
                                <li class="rounded-lg bg-slate-50 p-2.5 transition hover:bg-slate-100 dark:bg-slate-800/70 dark:hover:bg-slate-800">
                                    <a href="{{ $notification->data['url'] ?? '#' }}" class="block font-medium text-slate-800 hover:text-emerald-600 dark:text-slate-200 dark:hover:text-emerald-400">
                                        {{ $notification->data['commenter_name'] ?? 'Civitas' }} mengomentari "{{ $notification->data['target_title'] ?? '' }}"
                                    </a>
                                    <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">{{ $notification->data['excerpt'] ?? '' }}</p>
                                </li>
                            @empty
                                <li class="py-3 text-center text-slate-400 dark:text-slate-500">Tidak ada notifikasi baru.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <button type="button" id="user-menu-button" data-dropdown-toggle="user-dropdown"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    @if (auth()->user()->avatar_path)
                        <img src="{{ Storage::disk('public')->url(auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}"
                            class="h-6 w-6 rounded-full object-cover">
                    @else
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}
                        </span>
                    @endif
                    <span class="hidden max-w-28 truncate sm:inline">{{ auth()->user()->name }}</span>
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div id="user-dropdown" class="z-50 hidden w-56 divide-y divide-slate-100 rounded-xl border border-slate-200 bg-white shadow-lg dark:divide-slate-800 dark:border-slate-700 dark:bg-slate-900">
                    <div class="px-4 py-3 text-xs">
                        <p class="truncate font-semibold text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 truncate text-slate-500 dark:text-slate-400">{{ auth()->user()->role->label() }}</p>
                    </div>
                    <ul class="py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200">
                        <li>
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-800">Dashboard</a>
                        </li>
                        <li>
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-800">Profil Saya</a>
                        </li>
                        @can('access-admin')
                            <li>
                                <a href="{{ route('admin.analytics') }}" class="block px-4 py-2 text-emerald-700 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-slate-800">Analitik Admin</a>
                            </li>
                        @endcan
                        <li>
                            <a href="{{ route('publications.trash') }}" class="block px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-800">Tempat Sampah</a>
                        </li>
                    </ul>
                    <div class="py-1.5">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-xs font-medium text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-slate-800">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-emerald-600 sm:inline-block dark:text-slate-300 dark:hover:text-emerald-400">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700 sm:text-sm">
                    Daftar
                </a>
            @endguest

            <button data-collapse-toggle="navbar-mobile" type="button" aria-controls="navbar-mobile" aria-expanded="false"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 md:hidden dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                <span class="sr-only">Buka menu navigasi</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>

        <div id="navbar-mobile" class="hidden w-full md:order-1 md:flex md:w-auto">
            <x-nav-menu color="emerald" class="mt-3 flex-col items-start gap-2 border-t border-slate-100 pt-3 md:mt-0 md:flex-row md:items-center md:gap-6 md:border-0 md:pt-0 dark:border-slate-800">
                <x-nav-item :href="route('explore.index')" :active="request()->routeIs('explore.*')">Jelajah</x-nav-item>
                <x-nav-item :href="route('publications.index')" :active="request()->routeIs('publications.*')">Publikasi</x-nav-item>
                @auth
                    <x-nav-item :href="route('events.index')" :active="request()->routeIs('events.*')">Agenda</x-nav-item>
                @endauth
                <x-nav-item :href="route('about')" :active="request()->routeIs('about')">Tentang</x-nav-item>
                <x-nav-item :href="route('contact')" :active="request()->routeIs('contact')">Kontak</x-nav-item>
                @guest
                    <x-nav-item :href="route('login')" :active="request()->routeIs('login')" class="sm:hidden">Masuk</x-nav-item>
                @endguest
            </x-nav-menu>
        </div>
    </div>
</header>

@auth
    @push('scripts')
        @once
            <script>
                (() => {
                    const markAllBtn = document.getElementById('mark-all-read-btn');
                    const badge = document.getElementById('notification-badge');
                    const items = document.getElementById('notification-items');
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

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
                                items.innerHTML = '<li class="py-3 text-center text-slate-400 dark:text-slate-500">Semua notifikasi telah dibaca.</li>';
                            }
                        }
                    });
                })();
            </script>
        @endonce
    @endpush
@endauth
