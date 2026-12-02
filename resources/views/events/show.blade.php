@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
        <p class="text-xs font-semibold text-indigo-600">{{ $event->event_date->translatedFormat('d M Y, H:i') }} WIB • {{ $event->location }}</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $event->title }}</h1>
        <p class="mt-1 text-sm text-slate-500">Penyelenggara: {{ $event->user->name }}</p>

        <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-slate-700">
            {{ $event->description }}
        </div>
    </div>
@endsection
