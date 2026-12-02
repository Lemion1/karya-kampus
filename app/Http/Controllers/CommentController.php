<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Events\CommentPosted;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Publication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Publication $publication): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.min' => 'Komentar minimal :min karakter.',
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();

        $comment = $publication->comments()->create([
            'user_id' => $user->id,
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        CommentPosted::dispatch($comment);

        return response()->apiSuccess(
            CommentResource::make($comment),
            'Komentar berhasil ditambahkan.',
            201
        );
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        abort_if(
            $user->id !== $comment->user_id && $user->role !== UserRole::Admin,
            403,
            'Anda tidak memiliki izin menghapus komentar ini.'
        );

        $comment->delete();

        return response()->apiSuccess(null, 'Komentar berhasil dihapus.');
    }
}
