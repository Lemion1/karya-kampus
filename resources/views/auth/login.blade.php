@extends('layouts.guest')

@section('title', 'Masuk — KaryaKampus')

@section('content')
    <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Masuk ke Akun Anda</h1>
    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Gunakan email kampus atau akun terdaftar.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="nama@karyakampus.test"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-400">
            @error('email')
                <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kata Sandi</label>
            <div class="relative mt-1.5">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    placeholder="••••••••"
                    class="block w-full rounded-lg border border-slate-300 bg-white py-2.5 ps-3.5 pe-10 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-400">
                <button type="button" aria-label="Tampilkan kata sandi"
                    onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';"
                    class="absolute inset-y-0 end-0 flex items-center pe-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-xs sm:text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-400">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 dark:border-slate-600 dark:bg-slate-800">
                <span>Ingat saya</span>
            </label>
            <a href="{{ route('password.request') }}" class="font-medium text-emerald-600 hover:underline dark:text-emerald-400">
                Lupa kata sandi?
            </a>
        </div>

        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            Masuk
        </button>
    </form>

    @php
        $demoAccounts = [
            ['role' => 'Admin', 'name' => 'Admin KaryaKampus UNRI', 'email' => 'admin@karyakampus.test'],
            ['role' => 'Dosen', 'name' => 'Al Aminuddin, S.T., M.Sc', 'email' => 'dosen@karyakampus.test'],
            ['role' => 'Mahasiswa', 'name' => 'Sulthan Ghalib', 'email' => 'mahasiswa@karyakampus.test'],
        ];
    @endphp

    <div class="mt-6 rounded-xl border border-slate-200/80 bg-slate-50 p-3.5 dark:border-slate-800 dark:bg-slate-800/50">
        <div class="flex items-center justify-between gap-2 border-b border-slate-200/70 pb-2 dark:border-slate-700">
            <span class="text-xs font-semibold text-slate-800 dark:text-slate-100">Akun Demo Pengujian</span>
            <span class="rounded bg-white px-2 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-slate-900 dark:text-slate-300">
                pw: <span class="select-all font-semibold">password</span>
            </span>
        </div>

        <div class="mt-2.5 space-y-2">
            @foreach ($demoAccounts as $account)
                <div class="flex flex-col gap-2 rounded-lg border border-slate-200/70 bg-white p-2.5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700/80 dark:bg-slate-900">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-slate-900 dark:text-slate-100">
                            <span class="text-emerald-700 dark:text-emerald-400">{{ $account['role'] }}:</span>
                            {{ $account['name'] }}
                        </p>
                        <p class="mt-0.5 truncate font-mono text-[11px] text-slate-500 select-all dark:text-slate-400">
                            {{ $account['email'] }}
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5">
                        <button type="button" data-copy-email="{{ $account['email'] }}"
                            class="demo-copy-btn inline-flex items-center gap-1 rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-[11px] font-medium text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                            </svg>
                            <span>Salin</span>
                        </button>
                        <button type="button" data-fill-email="{{ $account['email'] }}"
                            class="demo-fill-btn rounded-md bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-emerald-700">
                            Isi Form
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <p class="mt-5 text-center text-sm text-slate-600 dark:text-slate-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-emerald-600 hover:underline dark:text-emerald-400">Daftar di sini</a>
    </p>

    <script>
        (() => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            document.querySelectorAll('.demo-copy-btn').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const email = btn.dataset.copyEmail;
                    if (!email || !navigator.clipboard) return;
                    await navigator.clipboard.writeText(email);
                    const label = btn.querySelector('span');
                    if (label) {
                        const prev = label.textContent;
                        label.textContent = 'Disalin';
                        setTimeout(() => { label.textContent = prev; }, 1500);
                    }
                });
            });

            document.querySelectorAll('.demo-fill-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (emailInput) emailInput.value = btn.dataset.fillEmail ?? '';
                    if (passwordInput) passwordInput.value = 'password';
                    emailInput?.focus();
                });
            });
        })();
    </script>
@endsection
