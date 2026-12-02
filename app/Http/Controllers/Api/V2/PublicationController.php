<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicationV2Resource;
use App\Models\Publication;
use Illuminate\Http\JsonResponse;

class PublicationController extends Controller
{
    public function index(): JsonResponse
    {
        $publications = Publication::published()
            ->with(['user.faculty', 'topics'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate(10);

        return response()->apiSuccess(
            PublicationV2Resource::collection($publications)->response()->getData(true),
            'Daftar publikasi v2 berhasil diambil.'
        );
    }

    public function show(Publication $publication): JsonResponse
    {
        $publication->load(['user.faculty', 'topics'])->loadCount('comments');

        return response()->apiSuccess(
            PublicationV2Resource::make($publication),
            'Detail publikasi v2 berhasil diambil.'
        );
    }
}
