@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span>Kontributor: <strong class="text-slate-800">{{ $contributor->name }}</strong></span>
            <span>{{ $publication->category->label() }}</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $publication->title }}</h1>

        <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-700">
            {{ $publication->body }}
        </div>
    </div>
@endsection
