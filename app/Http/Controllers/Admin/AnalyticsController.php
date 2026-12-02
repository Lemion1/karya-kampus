<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Topic;
use App\Services\AcademicMetricsService;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

#[Middleware('auth')]
#[Middleware('role:admin')]
class AnalyticsController extends Controller
{
    public function index(AcademicMetricsService $metricsService): View
    {
        // 1. Raw SQL dengan parameter binding
        $rawCategoryStats = DB::select(
            'SELECT category, COUNT(*) AS total, COALESCE(SUM(views_count), 0) AS total_views
             FROM publications
             WHERE status = ? AND deleted_at IS NULL
             GROUP BY category
             ORDER BY total DESC',
            [PublicationStatus::Published->value]
        );

        // 2. Query Builder: join, DB::raw, groupBy, having, orderByDesc
        $facultyRankings = DB::table('faculties')
            ->join('users', 'faculties.id', '=', 'users.faculty_id')
            ->join('publications', 'users.id', '=', 'publications.user_id')
            ->whereNull('publications.deleted_at')
            ->select(
                'faculties.name as faculty_name',
                'faculties.code as faculty_code',
                DB::raw('COUNT(publications.id) as publication_count'),
                DB::raw('SUM(publications.views_count) as total_views')
            )
            ->groupBy('faculties.id', 'faculties.name', 'faculties.code')
            ->having('publication_count', '>=', 1)
            ->orderByDesc('total_views')
            ->get();

        // 3. Query Builder upsert contoh sinkronisasi topik standar
        Topic::query()->upsert(
            [
                ['name' => 'Laravel', 'slug' => 'laravel', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Basis Data', 'slug' => 'basis-data', 'created_at' => now(), 'updated_at' => now()],
            ],
            ['slug'],
            ['name', 'updated_at']
        );

        // 4. Query Builder chunk(100) untuk menghitung total durasi log tanpa membebani memori
        $totalLogRequests = 0;
        DB::table('activity_logs')
            ->orderBy('id')
            ->chunk(100, function ($logs) use (&$totalLogRequests): void {
                $totalLogRequests += $logs->count();
            });

        // 5. Eloquent Collection metrics
        $collectionMetrics = $metricsService->summarizeCollectionMetrics();

        return view('admin.analytics', [
            'rawCategoryStats' => $rawCategoryStats,
            'facultyRankings' => $facultyRankings,
            'totalLogRequests' => $totalLogRequests,
            'collectionMetrics' => $collectionMetrics,
        ]);
    }
}
