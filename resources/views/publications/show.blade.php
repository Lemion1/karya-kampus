@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl">
        {{-- Flowbite Breadcrumb --}}
        <nav class="mb-5 flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 text-xs font-medium text-slate-500 md:space-x-2 dark:text-slate-400">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Beranda</a>
                </li>
                <li>
                    <span class="mx-1 text-slate-400">/</span>
                    <a href="{{ route('publications.index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400">Publikasi</a>
                </li>
                <li aria-current="page">
                    <span class="mx-1 text-slate-400">/</span>
                    <a href="{{ route('categories.show', $publication->category) }}" class="text-slate-700 hover:text-emerald-600 dark:text-slate-200 dark:hover:text-emerald-400">
                        {{ $publication->category->label() }}
                    </a>
                </li>
            </ol>
        </nav>

        <x-card padding="p-6 sm:p-10">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-badge color="emerald">{{ $publication->category->label() }}</x-badge>
                    <span class="inline-flex items-center gap-1 tabular-nums">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ new \App\Support\ReadingTime($publication->body) }}
                    </span>
                    <span class="inline-flex items-center gap-1 tabular-nums">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        {{ number_format($publication->views_count) }} views
                    </span>
                </div>

                {!! \Illuminate\Support\Facades\Blade::render('<x-badge :color="$color">{{ $label }}</x-badge>', [
                    'color' => $publication->status === \App\Enums\PublicationStatus::Published ? 'emerald' : 'amber',
                    'label' => $publication->status->label(),
                ]) !!}
            </div>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                {{ $publication->title }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                        {{ mb_strtoupper(mb_substr($publication->user?->name ?? 'KK', 0, 2)) }}
                    </span>
                    <div>
                        <a href="{{ route('contributors.by-id', $publication->user_id) }}" class="text-sm font-semibold text-slate-900 hover:text-emerald-600 dark:text-white dark:hover:text-emerald-400">
                            {{ $publication->user?->name ?? 'Civitas UNRI' }}
                        </a>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $publication->user?->faculty?->name ?? $publication->user?->role?->label() ?? 'Universitas Riau' }}
                            @if ($publication->published_at)
                                • Terbit @datetime($publication->published_at)
                            @endif
                        </p>
                    </div>
                </div>

                @if ($publication->topics->isNotEmpty())
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($publication->topics as $topic)
                            <a href="{{ route('publications.index', ['topic' => $topic->slug]) }}" class="transition hover:opacity-80">
                                <x-badge color="slate">#{{ $topic->name }}</x-badge>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($publication->cover_path)
                <img src="{{ Storage::disk('public')->url($publication->cover_path) }}" alt="{{ $publication->title }}"
                    class="mt-6 max-h-96 w-full rounded-xl border border-slate-200/80 object-cover dark:border-slate-800">
            @endif

            <div class="prose prose-slate dark:prose-invert mt-7 max-w-none prose-headings:tracking-tight prose-a:text-emerald-600 prose-pre:bg-slate-900 dark:prose-a:text-emerald-400">
                {!! \Illuminate\Support\Str::markdown($publication->body, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]) !!}
            </div>

            @if ($publication->document_path)
                <div class="mt-8 flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800 dark:bg-slate-800/50">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Lampiran Modul Privat</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Dilindungi Signed URL terenkripsi</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ URL::signedRoute('documents.download', ['publication' => $publication]) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                            Unduh Lampiran
                        </a>
                        @if (str_ends_with(strtolower($publication->document_path), '.pdf'))
                            <a href="{{ URL::signedRoute('documents.preview', ['publication' => $publication]) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                Pratinjau PDF
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            @auth
                @if (auth()->id() !== $publication->user_id)
                    <div class="mt-6 flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                </svg>
                            </span>
                            <span>Apresiasi kontribusi penulis dengan transfer poin akademik</span>
                        </div>
                        <form method="POST" action="{{ route('publications.appreciate', $publication) }}" class="flex items-center gap-2">
                            @csrf
                            <input id="amount" type="number" name="amount" value="5" min="1" max="50"
                                class="w-20 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs tabular-nums dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            <button type="submit" class="rounded-lg bg-amber-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-700">
                                Kirim Poin
                            </button>
                        </form>
                    </div>
                    @error('amount') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                @endif

                @canany(['update', 'delete'], $publication)
                    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-slate-100 pt-5 dark:border-slate-800">
                        @can('update', $publication)
                            <a href="{{ route('publications.edit', $publication) }}"
                                class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                Edit Karya
                            </a>
                            @if ($publication->status !== \App\Enums\PublicationStatus::Published)
                                <form method="POST" action="{{ route('publications.publish', $publication) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                        Terbitkan Sekarang
                                    </button>
                                </form>
                            @endif
                        @elsecan('access-admin')
                            <span class="text-xs text-slate-500 dark:text-slate-400">Mode Admin</span>
                        @endcan

                        @can('delete', $publication)
                            <button type="button" data-modal-target="delete-publication-modal" data-modal-toggle="delete-publication-modal"
                                class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">
                                Hapus
                            </button>

                            <x-confirm-modal
                                id="delete-publication-modal"
                                title="Pindahkan ke Tempat Sampah?"
                                message="Publikasi ini akan dipindahkan ke tempat sampah dan masih dapat dipulihkan."
                                confirm-label="Ya, Hapus"
                                :action="route('publications.destroy', $publication)"
                                method="DELETE" />
                        @endcan
                    </div>
                @endcanany

                @cannot('update', $publication)
                    <p class="mt-4 text-xs text-slate-400 dark:text-slate-500">Anda melihat karya ini sebagai pembaca.</p>
                @endcannot
            @endauth
        </x-card>

        {{-- Flowbite Discussion Section --}}
        <x-card class="mt-6" padding="p-6 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                Diskusi Akademik (<span class="tabular-nums">{{ $publication->comments->count() }}</span>)
            </h2>

            @auth
                <form id="ajax-comment-form" data-url="{{ route('comments.store', $publication) }}" class="mt-4 space-y-3">
                    <textarea id="comment-body" name="body" rows="3" placeholder="Tulis pertanyaan, koreksi, atau tanggapan Anda..."
                        class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-400"></textarea>
                    <p id="comment-error" class="hidden text-xs text-rose-600 dark:text-rose-400"></p>
                    <button type="submit" id="comment-submit-btn"
                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700 disabled:opacity-60">
                        <span>Kirim Komentar</span>
                    </button>
                </form>
            @endauth

            <div id="comments-list" class="mt-6 space-y-3">
                @forelse ($publication->comments as $comment)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/50" data-comment-id="{{ $comment->id }}">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                {{ mb_strtoupper(mb_substr($comment->user?->name ?? 'KK', 0, 2)) }}
                            </span>
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-semibold text-slate-900 dark:text-white">{{ $comment->user?->name ?? 'Civitas UNRI' }}</p>
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500">{{ $comment->created_at?->diffForHumans() }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>
                            </div>
                        </div>
                        @auth
                            @if (auth()->id() === $comment->user_id || auth()->user()?->role === \App\Enums\UserRole::Admin)
                                <button type="button" data-delete-url="{{ route('comments.destroy', $comment) }}"
                                    class="ajax-delete-comment shrink-0 text-xs font-medium text-rose-600 hover:underline dark:text-rose-400">
                                    Hapus
                                </button>
                            @endif
                        @endauth
                    </div>
                @empty
                    <p id="comments-empty" class="text-sm text-slate-500 dark:text-slate-400">Belum ada diskusi pada karya ini.</p>
                @endforelse
            </div>
        </x-card>

        @if (isset($relatedPublications) && $relatedPublications->isNotEmpty())
            <section class="mt-8">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Publikasi Terkait</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @each('partials.publication-card', $relatedPublications, 'publication')
                </div>
            </section>
        @endif
    </div>
@endsection

@prepend('styles')
    <style>
        .prose pre { border-radius: 0.75rem; overflow-x: auto; }
    </style>
@endprepend

@pushIf($publication->document_path !== null, 'scripts')
    <script>
        console.debug('Signed download tersedia untuk publikasi ini.');
    </script>
@endPushIf

@push('scripts')
    <script>
        (() => {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const form = document.getElementById('ajax-comment-form');
            const list = document.getElementById('comments-list');
            const errorBox = document.getElementById('comment-error');
            const submitBtn = document.getElementById('comment-submit-btn');

            if (form && list) {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    if (errorBox) {
                        errorBox.classList.add('hidden');
                        errorBox.textContent = '';
                    }
                    if (submitBtn) submitBtn.disabled = true;

                    try {
                        const textarea = document.getElementById('comment-body');
                        const response = await fetch(form.dataset.url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({ body: textarea.value }),
                        });

                        const payload = await response.json();
                        if (!response.ok) {
                            if (errorBox) {
                                errorBox.textContent = payload.errors?.body?.[0] ?? payload.message ?? 'Gagal mengirim komentar.';
                                errorBox.classList.remove('hidden');
                            }
                            return;
                        }

                        document.getElementById('comments-empty')?.remove();
                        const authorName = payload.data.user?.name ?? 'Anda';
                        const initials = authorName.slice(0, 2).toUpperCase();
                        const item = document.createElement('div');
                        item.className = 'flex items-start justify-between gap-3 rounded-xl border border-slate-200/70 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/50';
                        item.dataset.commentId = payload.data.id;
                        item.innerHTML = `
                            <div class="flex items-start gap-3">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300"></span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-xs font-semibold text-slate-900 dark:text-white"></p>
                                        <span class="text-[11px] text-slate-400">baru saja</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300"></p>
                                </div>
                            </div>
                            <button type="button" data-delete-url="/comments/${payload.data.id}" class="ajax-delete-comment shrink-0 text-xs font-medium text-rose-600 hover:underline dark:text-rose-400">Hapus</button>
                        `;
                        item.querySelector('span').textContent = initials;
                        item.querySelector('p.text-xs').textContent = authorName;
                        item.querySelector('p.text-sm').textContent = payload.data.body;
                        list.prepend(item);
                        textarea.value = '';
                    } finally {
                        if (submitBtn) submitBtn.disabled = false;
                    }
                });
            }

            if (list) {
                list.addEventListener('click', async (e) => {
                    const btn = e.target.closest('.ajax-delete-comment');
                    if (!btn) return;
                    const res = await fetch(btn.dataset.deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                    });
                    if (res.ok) {
                        btn.closest('[data-comment-id]')?.remove();
                    }
                });
            }
        })();
    </script>
@endpush
