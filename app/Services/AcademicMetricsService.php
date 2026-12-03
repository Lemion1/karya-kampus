<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Models\Faculty;
use App\Models\Publication;
use App\Models\StudyEvent;
use App\Models\StudyProgram;
use Illuminate\Support\Collection;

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

    public function totalFaculties(): int
    {
        return Faculty::query()->count();
    }

    public function totalStudyPrograms(): int
    {
        return StudyProgram::query()->count();
    }

    public function topPublished(): ?Publication
    {
        return Publication::published()
            ->with('user')
            ->orderByDesc('views_count')
            ->first();
    }

    /**
     * Summarize publication metrics using Eloquent Collection methods and lazyById.
     *
     * @return array{
     *     titles: list<string>,
     *     keys: list<int|string>,
     *     top_publication: Publication|null,
     *     category_counts: array<string, int>,
     *     grouped_by_status: array<string, int>,
     *     popular_count: int,
     *     total_views_via_reduce: int,
     *     has_high_view_item: bool,
     *     lazy_processed: int,
     * }
     */
    public function summarizeCollectionMetrics(): array
    {
        $publications = Publication::query()->with('user')->get();

        $titles = $publications->pluck('title')->values()->all();
        $keys = $publications->modelKeys();
        $topPublication = $publications->sortByDesc('views_count')->firstWhere('status', PublicationStatus::Published);

        $categoryCounts = $publications
            ->countBy(fn (Publication $pub): string => $pub->category->value)
            ->all();

        $groupedByStatus = $publications
            ->groupBy(fn (Publication $pub): string => $pub->status->value)
            ->map(fn (Collection $group): int => $group->count())
            ->all();

        $popular = $publications->filter(fn (Publication $pub): bool => $pub->views_count >= 100);
        $totalViewsReduce = $publications->reduce(
            fn (int $carry, Publication $pub): int => $carry + $pub->views_count,
            0
        );

        $hasHighView = $publications->contains(fn (Publication $pub): bool => $pub->views_count >= 50);

        $lazyProcessed = 0;
        Publication::query()->lazyById(100)->each(function () use (&$lazyProcessed): void {
            $lazyProcessed++;
        });

        return [
            'titles' => $titles,
            'keys' => $keys,
            'top_publication' => $topPublication,
            'category_counts' => $categoryCounts,
            'grouped_by_status' => $groupedByStatus,
            'popular_count' => $popular->count(),
            'total_views_via_reduce' => $totalViewsReduce,
            'has_high_view_item' => $hasHighView,
            'lazy_processed' => $lazyProcessed,
        ];
    }
}
