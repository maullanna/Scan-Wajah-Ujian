<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\FaceLog;
use Illuminate\Support\Facades\Log;

class SaveFaceLog implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 30;
    public $tries = 3;

    protected $data;

    /**
     * Create a new job instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            FaceLog::create([
                'peserta_id' => $this->data['peserta_id'],
                'match' => $this->data['match'],
                'distance' => $this->data['distance'],
                'capture_path' => $this->data['capture_path']
            ]);

            Log::info('Face log saved successfully', [
                'peserta_id' => $this->data['peserta_id'],
                'match' => $this->data['match']
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to save face log', [
                'error' => $e->getMessage(),
                'data' => $this->data
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SaveFaceLog job failed', [
            'error' => $exception->getMessage(),
            'data' => $this->data
        ]);
    }
}
