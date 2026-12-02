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
