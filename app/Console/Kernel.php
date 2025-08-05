<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Student;
use App\Models\FaceLog;
use Illuminate\Support\Facades\Http;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Monitoring periodik face verification setiap 3 menit
        $schedule->call(function () {
            $pesertas = Student::where('sedang_ujian', true)->get();
            
            foreach ($pesertas as $peserta) {
                $capturePath = $peserta->ambilFotoWebcam(); // method capture

                $response = Http::withHeaders([
                    'X-API-KEY' => env('PYTHON_API_KEY')
                ])->post(env('PYTHON_API_URL') . '/verify', [
                    'peserta_id' => $peserta->id,
                    'ref_path' => $peserta->foto_url,
                    'capture_path' => $capturePath
                ]);

                $result = $response->json();

                // Dispatch job untuk save log (non-blocking)
                \App\Jobs\SaveFaceLog::dispatch([
                    'peserta_id' => $peserta->id,
                    'match' => $result['match'] ?? false,
                    'distance' => $result['distance'] ?? null,
                    'capture_path' => $capturePath
                ]);

                if (!($result['match'] ?? false)) {
                    $peserta->increment('mismatch_count');
                    
                    // Broadcast event untuk notifikasi admin
                    $faceLog = new \App\Models\FaceLog([
                        'peserta_id' => $peserta->id,
                        'match' => false,
                        'distance' => $result['distance'] ?? null,
                        'capture_path' => $capturePath
                    ]);
                    
                    event(new \App\Events\MismatchDetected($faceLog));
                    
                    if ($peserta->mismatch_count >= 3) {
                        $peserta->pauseUjian();
                    }
                }
            }
        })->everyThreeMinutes();

        // Clean old face logs daily
        $schedule->command('face-logs:clean')->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
} 