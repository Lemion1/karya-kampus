<?php

namespace App\Http\Controllers;

use App\Actions\CreatePublicationAction;
use App\Enums\PublicationCategory;
use App\Enums\PublicationStatus;
use App\Http\Requests\StorePublicationRequest;
use App\Http\Requests\UpdatePublicationRequest;
use App\Http\Resources\PublicationResource;
use App\Models\Faculty;
use App\Models\Publication;
use App\Models\Topic;
use App\Services\PublicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Blade;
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

    public function index(Request $request): View|Response
    {
        $request->mergeIfMissing([
            'per_page' => 10,
            'published_only' => true,
        ]);

        $perPage = min(50, max(1, $request->integer('per_page', 10)));
        $publishedOnly = $request->boolean('published_only', true);
        $fromDate = $request->date('from');
        $filters = $request->only(['q', 'category', 'faculty', 'topic', 'from', 'per_page']);

        $query = Publication::query()
            ->when($publishedOnly, fn ($q) => $q->published())
            ->when($request->filled('q'), function ($q) use ($request): void {
                $keyword = $request->string('q')->trim()->toString();
                $q->where('title', 'like', "%{$keyword}%");
            })
            ->when($fromDate !== null, fn ($q) => $q->whereDate('published_at', '>=', $fromDate))
            ->when($request->filled('faculty'), function ($q) use ($request): void {
                $facultyCode = $request->string('faculty')->trim()->toString();
                $q->whereHas('user.faculty', fn ($fq) => $fq->where('code', $facultyCode));
            })
            ->when($request->has('topic') && $request->filled('topic'), function ($q) use ($request): void {
                $slug = $request->string('topic')->trim()->toString();
                $q->whereHas('topics', fn ($topicQuery) => $topicQuery->where('slug', $slug));
            });

        $request->whenHas('category', function () use ($request, $query): void {
            $category = $request->enum('category', PublicationCategory::class);
            if ($category !== null) {
                $query->where('category', $category);
            }
        });

        $publications = $query
            ->with(['user.faculty', 'topics'])
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();

        $viewData = [
            'publications' => $publications,
            'topics' => Topic::query()->orderBy('name')->get(),
            'faculties' => Faculty::query()->orderBy('name')->get(),
            'filters' => $filters,
        ];

        if ($request->boolean('fragment') || $request->ajax()) {
            return response(view('publications.index', $viewData)->fragment('publication-list'));
        }

        return view('publications.index', $viewData);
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

    public function show(Request $request, Publication $publication): Response|JsonResponse|PublicationResource
    {
        $publication->increment('views_count');
        $publication->load(['user.faculty', 'topics', 'comments.user']);

        if ($request->wantsMarkdown()) {
            $markdown = "# {$publication->title}\n\n"
                ."**Kategori:** {$publication->category->label()}\n"
                ."**Penulis:** {$publication->user->name}\n\n"
                .$publication->body;

            return response($markdown, 200)
                ->withHeaders([
                    'Content-Type' => 'text/markdown; charset=UTF-8',
                    'X-Content-Format' => 'markdown',
                ])
                ->withoutHeader('X-Powered-By');
        }

        if ($request->expectsJson()) {
            return response()->apiSuccess(
                PublicationResource::make($publication),
                'Detail publikasi berhasil diambil.'
            );
        }

        $relatedPublications = Publication::published()
            ->where('id', '!=', $publication->id)
            ->where(function ($q) use ($publication): void {
                $q->where('category', $publication->category);
                if ($publication->user?->faculty_id) {
                    $q->orWhereHas('user', fn ($uq) => $uq->where('faculty_id', $publication->user->faculty_id));
                }
            })
            ->with(['user.faculty', 'topics'])
            ->latest('published_at')
            ->take(3)
            ->get();

        $statusBadgeHtml = Blade::render('<x-badge :color="$color">{{ $label }}</x-badge>', [
            'color' => $publication->status === PublicationStatus::Published ? 'emerald' : 'amber',
            'label' => $publication->status->label(),
        ]);

        return response()
            ->view('publications.show', [
                'publication' => $publication,
                'relatedPublications' => $relatedPublications,
                'statusBadgeHtml' => $statusBadgeHtml,
            ])
            ->withHeaders([
                'X-Content-Format' => 'html',
            ])
            ->withoutHeader('X-Powered-By');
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
