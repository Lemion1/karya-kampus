<?php

namespace App\Events;

use App\Models\Publication;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PublicationPublished
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly Publication $publication,
    ) {}
}
