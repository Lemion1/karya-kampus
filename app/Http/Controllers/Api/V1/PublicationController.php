<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreatePublicationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePublicationRequest;
use App\Http\Requests\UpdatePublicationRequest;
use App\Http\Resources\PublicationResource;
use App\Models\Publication;
use App\Services\PublicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $page = $request->integer('page', 1);
        $cacheKey = 'api.v1.publications.page.'.$page;

        $publications = Cache::remember($cacheKey, now()->addMinutes(5), fn () => Publication::published()
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(10));

        return response()->apiSuccess(
            PublicationResource::collection($publications)->response()->getData(true),
            'Daftar publikasi v1 berhasil diambil.'
        );
    }

    public function store(StorePublicationRequest $request, CreatePublicationAction $action): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $publication = $action($request->validated(), $user)->load(['user', 'topics']);
        Cache::forget('api.v1.publications.page.1');

        return response()->apiSuccess(
            PublicationResource::make($publication),
            'Publikasi berhasil dibuat.',
            201
        );
    }

    public function show(Publication $publication): JsonResponse
    {
        $publication->load(['user', 'topics']);

        return response()->apiSuccess(
            PublicationResource::make($publication),
            'Detail publikasi v1 berhasil diambil.'
        );
    }

    public function update(
        UpdatePublicationRequest $request,
        Publication $publication,
        PublicationService $service,
    ): JsonResponse {
        abort_if($request->user()?->cannot('update', $publication), 403, 'Bukan karya milik Anda.');

        $updated = $service->update($publication, $request->validated())->load(['user', 'topics']);
        Cache::forget('api.v1.publications.page.1');

        return response()->apiSuccess(
            PublicationResource::make($updated),
            'Publikasi berhasil diperbarui.'
        );
    }

    public function destroy(Request $request, Publication $publication, PublicationService $service): JsonResponse
    {
        abort_if($request->user()?->cannot('delete', $publication), 403, 'Bukan karya milik Anda.');

        $service->delete($publication);
        Cache::forget('api.v1.publications.page.1');

        return response()->apiSuccess(null, 'Publikasi berhasil dihapus.');
    }
}
