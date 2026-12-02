<?php

namespace App\Services;

use App\Models\Publication;
use App\Models\StudyEvent;

class AcademicMetricsService
{
    public function totalPublished(): int
    {
        return Publication::published()->count();
    }

    public function totalUpcomingEvents(): int
    {
        return StudyEvent::query()
            ->where('event_date', '>=', now())
            ->count();
    }

    public function totalViews(): int
    {
        return (int) Publication::published()->sum('views_count');
    }
}
