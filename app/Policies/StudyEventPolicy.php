<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\StudyEvent;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StudyEventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, StudyEvent $studyEvent): bool
    {
        return true;
    }

    public function create(User $user): Response
    {
        return in_array($user->role, [UserRole::Dosen, UserRole::Admin], true)
            ? Response::allow()
            : Response::deny('Hanya dosen atau admin yang dapat membuat agenda resmi kampus.');
    }

    public function update(User $user, StudyEvent $studyEvent): Response
    {
        return $user->id === $studyEvent->user_id
            ? Response::allow()
            : Response::deny('Anda tidak memiliki izin mengubah agenda ini.');
    }

    public function delete(User $user, StudyEvent $studyEvent): Response
    {
        return $user->id === $studyEvent->user_id
            ? Response::allow()
            : Response::deny('Anda tidak memiliki izin menghapus agenda ini.');
    }
}
