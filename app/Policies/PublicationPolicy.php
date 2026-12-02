<?php

namespace App\Policies;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;

class PublicationPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Publication $publication): bool
    {
        if ($publication->published_at !== null) {
            return true;
        }

        return $user !== null && $user->id === $publication->user_id;
    }

    public function create(User $user): Response
    {
        return Gate::denyIf(! $user->active, 'Akun Anda sedang dinonaktifkan.');
    }

    public function update(User $user, Publication $publication, ?string $category = null): Response
    {
        if ($user->id !== $publication->user_id) {
            return Response::deny('Bukan karya milik Anda.');
        }

        if ($category !== null && $publication->category->value !== $category && ! $user->is_verified_member) {
            return Response::deny('Hanya anggota terverifikasi yang dapat mengubah kategori karya.');
        }

        return Response::allow();
    }

    public function delete(User $user, Publication $publication): Response
    {
        return $user->id === $publication->user_id
            ? Response::allow()
            : Response::deny('Bukan karya milik Anda.');
    }

    public function restore(User $user, Publication $publication): Response
    {
        return $user->id === $publication->user_id
            ? Response::allow()
            : Response::deny('Bukan karya milik Anda.');
    }
}
