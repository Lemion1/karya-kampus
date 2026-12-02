<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\StudyEvent;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'latestPublications' => Publication::published()
                ->with(['user', 'topics'])
                ->latest('published_at')
                ->take(6)
                ->get(),
            'upcomingEvents' => StudyEvent::query()
                ->where('event_date', '>=', now())
                ->orderBy('event_date')
                ->take(3)
                ->get(),
        ]);
    }
}
