<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\StudyEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->load('faculty', 'profile');

        $recentPublications = $user->publications()
            ->latest()
            ->take(5)
            ->get();

        $upcomingEvents = StudyEvent::query()
            ->where('event_date', '>=', now())
            ->orderBy('event_date')
            ->take(4)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'widgetComponent' => 'widgets.academic-summary',
            'chartData' => [
                'publications' => $user->publications()->count(),
                'published' => Publication::published()->where('user_id', $user->id)->count(),
                'points' => $user->points,
            ],
            'publicationsCount' => $user->publications()->count(),
            'publishedCount' => Publication::published()->where('user_id', $user->id)->count(),
            'upcomingEventsCount' => StudyEvent::query()->where('event_date', '>=', now())->count(),
            'recentPublications' => $recentPublications,
            'upcomingEvents' => $upcomingEvents,
        ]);
    }
}
