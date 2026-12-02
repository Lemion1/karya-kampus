<?php

namespace App\Actions;

use App\Models\Publication;
use App\Models\User;
use App\Services\PublicationService;

final class CreatePublicationAction
{
    public function __construct(
        private readonly PublicationService $publicationService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function __invoke(array $data, User $user): Publication
    {
        return $this->publicationService->create($data, $user);
    }
}
