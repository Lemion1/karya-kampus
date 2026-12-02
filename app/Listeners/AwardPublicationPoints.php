<?php

namespace App\Listeners;

use App\Events\PublicationPublished;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AwardPublicationPoints implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(PublicationPublished $event): void
    {
        $event->publication->user()->increment('points', 10);
    }
}
