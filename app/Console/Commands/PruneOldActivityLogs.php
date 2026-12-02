<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class PruneOldActivityLogs extends Command
{
    protected $signature = 'logs:prune {--days=30 : Hapus log aktivitas yang lebih tua dari N hari}';

    protected $description = 'Menghapus catatan activity_logs lama untuk menjaga ukuran database';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $deleted = ActivityLog::query()
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info("Berhasil menghapus {$deleted} log aktivitas yang lebih lama dari {$days} hari.");

        return self::SUCCESS;
    }
}
