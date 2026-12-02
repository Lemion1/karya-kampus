<article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
    <x-badge color="indigo">{{ $publication->category->label() }}</x-badge>
    <h3 class="mt-3 text-base font-semibold text-slate-900">
        <a href="{{ route('publications.show', $publication) }}" class="hover:text-indigo-600">
            {{ $publication->title }}
        </a>
    </h3>
    <p class="mt-1 text-xs text-slate-500">
        Oleh {{ $publication->user->name }} • @datetime($publication->published_at)
    </p>
</article>
