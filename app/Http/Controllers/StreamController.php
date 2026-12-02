<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Publication;
use Generator;
use Illuminate\Http\StreamedEvent;
use Symfony\Component\HttpFoundation\StreamedJsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StreamController extends Controller
{
    public function streamJson(): StreamedJsonResponse
    {
        return response()->streamJson([
            'publications' => Publication::published()
                ->select(['id', 'title', 'slug', 'category', 'views_count', 'published_at'])
                ->cursor(),
        ]);
    }

    public function activityStream(): StreamedResponse
    {
        return response()->eventStream(function (): Generator {
            $logs = ActivityLog::query()
                ->latest('id')
                ->take(5)
                ->get(['id', 'method', 'path', 'status_code', 'duration_ms', 'created_at']);

            foreach ($logs as $log) {
                yield new StreamedEvent(
                    event: 'activity',
                    data: [
                        'id' => $log->id,
                        'method' => $log->method,
                        'path' => $log->path,
                        'status_code' => $log->status_code,
                        'duration_ms' => $log->duration_ms,
                    ],
                );
            }
        });
    }

    public function reportStream(): StreamedResponse
    {
        return response()->stream(function (): void {
            foreach ($this->generateCsvRows() as $row) {
                echo $row;
                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
            }
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="laporan-karyakampus.csv"',
        ]);
    }

    /**
     * @return Generator<int, string>
     */
    protected function generateCsvRows(): Generator
    {
        yield "ID,Judul,Kategori,Views\n";

        foreach (Publication::published()->cursor() as $publication) {
            $title = str_replace('"', '""', $publication->title);
            yield "{$publication->id},\"{$title}\",{$publication->category->value},{$publication->views_count}\n";
        }
    }
}
