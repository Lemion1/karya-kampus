<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class PublicationController extends Controller implements HasMiddleware
{
    /**
     * @return array<int, Middleware|string>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    public function index(Request $request): View
    {
        $publications = Publication::published()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $q = $request->string('q')->trim()->toString();
                $query->where('title', 'like', "%{$q}%");
            })
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('publications.index', [
            'publications' => $publications,
        ]);
    }

    public function create(): View
    {
        return view('publications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('publications.index');
    }

    public function show(Publication $publication): View
    {
        $publication->load(['user.faculty', 'topics', 'comments.user']);

        return view('publications.show', [
            'publication' => $publication,
        ]);
    }

    public function edit(Publication $publication): View
    {
        return view('publications.edit', [
            'publication' => $publication,
        ]);
    }

    public function update(Request $request, Publication $publication): RedirectResponse
    {
        return redirect()->route('publications.show', $publication);
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->delete();

        return redirect()->route('publications.index')->with('status', 'Publikasi dipindahkan ke arsip.');
    }
}
