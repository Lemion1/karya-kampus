<?php

namespace App\Http\Controllers;

use App\Actions\CreatePublicationAction;
use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Http\Requests\StorePublicationRequest;
use App\Http\Requests\UpdatePublicationRequest;
use App\Models\Publication;
use App\Models\Topic;
use App\Services\PublicationService;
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
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->where('category', $request->string('category')->toString());
            })
            ->when($request->filled('topic'), function ($query) use ($request): void {
                $slug = $request->string('topic')->toString();
                $query->whereHas('topics', fn ($q) => $q->where('slug', $slug));
            })
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('publications.index', [
            'publications' => $publications,
            'topics' => Topic::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('publications.create', [
            'categories' => PublicationCategory::cases(),
            'statuses' => PublicationStatus::cases(),
            'topics' => Topic::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StorePublicationRequest $request, CreatePublicationAction $action): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $publication = $action($request->validated(), $user);

        return redirect()
            ->route('publications.show', $publication)
            ->with('status', 'Publikasi berhasil disimpan.');
    }

    public function show(Publication $publication): View
    {
        $publication->increment('views_count');
        $publication->load(['user.faculty', 'topics', 'comments.user']);

        return view('publications.show', [
            'publication' => $publication,
        ]);
    }

    public function edit(Request $request, Publication $publication): View
    {
        abort_if($request->user()?->cannot('update', $publication), 403, 'Bukan karya milik Anda.');

        return view('publications.edit', [
            'publication' => $publication->load('topics'),
            'categories' => PublicationCategory::cases(),
            'statuses' => PublicationStatus::cases(),
            'topics' => Topic::query()->orderBy('name')->get(),
        ]);
    }

    public function update(
        UpdatePublicationRequest $request,
        Publication $publication,
        PublicationService $service,
    ): RedirectResponse {
        $category = $request->string('category')->toString();
        abort_if(
            $request->user()?->cannot('update', [$publication, $category]),
            403,
            'Anda tidak memiliki izin mengubah karya ini.'
        );

        $service->update($publication, $request->validated());

        return redirect()
            ->route('publications.show', $publication->fresh())
            ->with('status', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Publication $publication, PublicationService $service): RedirectResponse
    {
        abort_if($request->user()?->cannot('delete', $publication), 403, 'Bukan karya milik Anda.');

        $service->delete($publication);

        return redirect()
            ->route('publications.index')
            ->with('status', 'Publikasi dipindahkan ke tempat sampah.');
    }

    public function trash(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $trashed = Publication::onlyTrashed()
            ->where('user_id', $user->id)
            ->latest('deleted_at')
            ->paginate(10);

        return view('publications.trash', [
            'publications' => $trashed,
        ]);
    }

    public function restore(int $id, PublicationService $service): RedirectResponse
    {
        $publication = $service->restore($id);

        return redirect()
            ->route('publications.show', $publication)
            ->with('status', 'Publikasi berhasil dipulihkan.');
    }

    public function forceDestroy(int $id, PublicationService $service): RedirectResponse
    {
        $service->forceDelete($id);

        return redirect()
            ->route('publications.trash')
            ->with('status', 'Publikasi dihapus permanen beserta file lampirannya.');
    }
}
