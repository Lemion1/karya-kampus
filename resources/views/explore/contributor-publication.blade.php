@extends('layouts.app')

@section('title', $publication->title.' — '.$contributor->name)

@section('content')
    <x-card class="mx-auto max-w-3xl" padding="p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                    {{ mb_strtoupper(mb_substr($contributor->name, 0, 2)) }}
                </span>
                <span>Kontributor: <strong class="text-slate-900 dark:text-white">{{ $contributor->name }}</strong></span>
            </div>
            <x-badge color="emerald">{{ $publication->category->label() }}</x-badge>
        </div>

        <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">{{ $publication->title }}</h1>

        <div class="prose prose-slate dark:prose-invert mt-6 max-w-none prose-a:text-emerald-600 prose-pre:bg-slate-900">
            {!! \Illuminate\Support\Str::markdown($publication->body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]) !!}
        </div>
    </x-card>
@endsection
