<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FaceLog;
use Illuminate\Support\Facades\Log;

class CleanOldFaceLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'face-logs:clean {--days=60 : Number of days to keep logs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean old face verification logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Cleaning face logs older than {$days} days...");

        // Count logs to be deleted
        $countToDelete = FaceLog::where('created_at', '<', $cutoffDate)->count();
        
        if ($countToDelete === 0) {
            $this->info('No old logs to clean.');
            return 0;
        }

        // Delete old logs
        $deleted = FaceLog::where('created_at', '<', $cutoffDate)->delete();

        $this->info("Successfully deleted {$deleted} old face logs.");

        // Log the cleanup
        Log::info("Face logs cleanup completed", [
            'deleted_count' => $deleted,
            'cutoff_date' => $cutoffDate->format('Y-m-d H:i:s'),
            'days_kept' => $days
        ]);

        return 0;
    }
}
