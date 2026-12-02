@extends('layouts.app')

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <div class="flex items-center gap-2">
                <x-badge color="indigo">{{ $publication->category->label() }}</x-badge>
                <span>{{ new \App\Support\ReadingTime($publication->body) }}</span>
            </div>

            {!! \Illuminate\Support\Facades\Blade::render('<x-badge :color="$color">{{ $label }}</x-badge>', [
                'color' => $publication->status === \App\Enums\PublicationStatus::Published ? 'emerald' : 'amber',
                'label' => $publication->status->label(),
            ]) !!}
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $publication->title }}</h1>
        <p class="mt-1 text-sm text-slate-500">
            Oleh {{ $publication->user->name }}
            @if ($publication->published_at)
                • Terbit @datetime($publication->published_at)
            @endif
        </p>

        <div class="prose prose-slate mt-6 max-w-none text-sm leading-relaxed text-slate-700">
            {!! \Illuminate\Support\Str::markdown($publication->body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]) !!}
        </div>

        @if ($publication->document_path)
            <div class="mt-6 border-t border-slate-100 pt-4">
                <a href="{{ URL::signedRoute('documents.download', ['publication' => $publication]) }}"
                    class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                    Unduh Lampiran Modul (Signed URL)
                </a>
            </div>
        @endif
    </x-card>
@endsection

@prepend('styles')
    <style>
        .prose pre { background: #0f172a; color: #f8fafc; padding: 1rem; border-radius: 0.75rem; overflow-x: auto; }
    </style>
@endprepend

@pushIf($publication->document_path !== null, 'scripts')
    <script>
        console.debug('Signed download tersedia untuk publikasi ini.');
    </script>
@endPushIf
