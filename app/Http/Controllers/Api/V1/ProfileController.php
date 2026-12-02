<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->load(['faculty', 'profile']);

        return response()->apiSuccess([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'faculty' => $user->faculty?->only(['id', 'name', 'code']),
            'profile' => $user->profile?->only(['prodi', 'angkatan', 'bio', 'linkedin_url']),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $validated = $request->validate([
            'prodi' => ['nullable', 'string', 'max:120'],
            'angkatan' => ['nullable', 'integer', 'min:1990', 'max:2035'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
        ]);

        $profile = $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return response()->apiSuccess($profile, 'Profil akademik berhasil diperbarui via API.');
    }
}
