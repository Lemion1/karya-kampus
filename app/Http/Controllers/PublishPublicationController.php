<?php

namespace App\Http\Controllers;

use App\Enums\PublicationStatus;
use App\Events\PublicationPublished;
use App\Models\Publication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublishPublicationController extends Controller
{
    public function __invoke(Request $request, Publication $publication): RedirectResponse
    {
        $publication->update([
            'status' => PublicationStatus::Published,
            'published_at' => $publication->published_at ?? now(),
        ]);

        PublicationPublished::dispatch($publication);

        return redirect()
            ->route('publications.show', $publication)
            ->with('status', 'Publikasi berhasil diterbitkan.');
    }
}
