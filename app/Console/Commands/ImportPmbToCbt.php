<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class ImportPmbToCbt extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pmb:import-to-cbt {--email= : Import specific email} {--all : Import all PMB participants}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import PMB participants to CBT students table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting PMB to CBT import...');

        try {
            // Get PMB data
            $response = Http::withToken(env('PMB_API_TOKEN'))
                ->timeout(10)
                ->get(env('PMB_API_URL') . '/api/peserta');

            if (!$response->successful()) {
                $this->error('Failed to fetch PMB data');
                return 1;
            }

            $pmbData = $response->json();
            $imported = 0;
            $skipped = 0;
            $errors = 0;

            foreach ($pmbData as $peserta) {
                $email = $peserta['email'] ?? null;
                
                if (!$email) {
                    $this->warn("Skipping peserta without email: " . ($peserta['nama'] ?? 'Unknown'));
                    $skipped++;
                    continue;
                }

                // Check if specific email requested
                if ($this->option('email') && $email !== $this->option('email')) {
                    continue;
                }

                // Check if student already exists
                $existingStudent = Student::where('email', $email)->first();
                
                if ($existingStudent) {
                    $this->line("Student already exists: {$email}");
                    $skipped++;
                    continue;
                }

                // Create new student
                try {
                    $student = Student::create([
                        'email' => $email,
                        'name' => $peserta['nama'] ?? 'Unknown',
                        'password' => Hash::make('password123'), // Default password
                        'school_origin' => 'PMB Import',
                        'gender' => $peserta['jenis_kelamin'] ?? 'L',
                        'foto_url' => $peserta['foto_url'] ?? null,
                        'pmb_id' => $peserta['id'] ?? null,
                        'classroom_id' => 1, // Default classroom, adjust as needed
                    ]);

                    $this->info("Imported: {$email} - {$peserta['nama']}");
                    $imported++;

                } catch (\Exception $e) {
                    $this->error("Error importing {$email}: " . $e->getMessage());
                    $errors++;
                }
            }

            $this->newLine();
            $this->info("Import completed:");
            $this->line("- Imported: {$imported}");
            $this->line("- Skipped: {$skipped}");
            $this->line("- Errors: {$errors}");

            if ($imported > 0) {
                $this->warn("Default password for new students: password123");
                $this->warn("Please change passwords after first login!");
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("Import failed: " . $e->getMessage());
            return 1;
        }
    }
} 