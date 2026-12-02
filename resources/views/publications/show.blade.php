@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <span class="rounded-md bg-indigo-50 px-2.5 py-1 font-semibold text-indigo-700">{{ $publication->category->label() }}</span>
            <span>Status: {{ $publication->status->label() }}</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $publication->title }}</h1>
        <p class="mt-1 text-sm text-slate-500">
            Oleh {{ $publication->user->name }}
            @if ($publication->published_at)
                • Terbit {{ $publication->published_at->translatedFormat('d M Y') }}
            @endif
        </p>

        <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-700">
            {{ $publication->body }}
        </div>

        @if ($publication->document_path)
            <div class="mt-6 border-t border-slate-100 pt-4">
                <a href="{{ URL::signedRoute('documents.download', ['publication' => $publication]) }}"
                    class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                    Unduh Lampiran Modul (Signed URL)
                </a>
            </div>
        @endif
    </div>
@endsection
