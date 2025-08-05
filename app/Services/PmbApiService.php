<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PmbApiService
{
    protected $baseUrl;
    protected $token;

    public function __construct()
    {
        $this->baseUrl = env('PMB_API_URL');
        $this->token = env('PMB_API_TOKEN');
    }

    /**
     * Ambil semua peserta PMB (hanya field yang dibutuhkan)
     */
    public function getAllPeserta()
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(10) // Set timeout 10 detik
                ->retry(2, 1000) // Retry 2 kali dengan delay 1 detik
                ->get($this->baseUrl . '/api/peserta');

            if ($response->successful()) {
                return collect($response->json())->map(function($p) {
                    $fotoUrl = $p['foto_url'] ?? '';
                    
                    // Validate foto URL
                    if (!empty($fotoUrl) && !filter_var($fotoUrl, FILTER_VALIDATE_URL)) {
                        $fotoUrl = ''; // Set empty if invalid URL
                    }
                    
                    return [
                        'id' => $p['id'] ?? '',
                        'no' => $p['no'] ?? '',
                        'nama' => $p['nama'] ?? '',
                        'email' => $p['email'] ?? '',
                        'jenis_kelamin' => $p['jenis_kelamin'] ?? '',
                        'foto_url' => $fotoUrl,
                        'status_seleksi' => $p['status_seleksi'] ?? '',
                    ];
                })->all();
            }

            \Log::warning('PMB API response not successful', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error('PMB API connection timeout', [
                'url' => $this->baseUrl . '/api/peserta',
                'error' => $e->getMessage()
            ]);
            
            return [];
        } catch (\Exception $e) {
            \Log::error('PMB API error', [
                'url' => $this->baseUrl . '/api/peserta',
                'error' => $e->getMessage()
            ]);
            
            return [];
        }
    }

    /**
     * Ambil statistik peserta
     */
    public function getStats()
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(10)
                ->retry(2, 1000)
                ->get($this->baseUrl . '/api/peserta-count');

            if ($response->successful()) {
                return $response->json();
            }

            \Log::warning('PMB API stats response not successful', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return ['total_peserta' => 0, 'total_peserta_lolos' => 0];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            \Log::error('PMB API stats connection timeout', [
                'url' => $this->baseUrl . '/api/peserta-count',
                'error' => $e->getMessage()
            ]);
            
            return ['total_peserta' => 0, 'total_peserta_lolos' => 0];
        } catch (\Exception $e) {
            \Log::error('PMB API stats error', [
                'url' => $this->baseUrl . '/api/peserta-count',
                'error' => $e->getMessage()
            ]);
            
            return ['total_peserta' => 0, 'total_peserta_lolos' => 0];
        }
    }

    /**
     * Ambil data peserta berdasarkan email
     */
    public function getPesertaByEmail($email)
    {
        try {
            // Coba endpoint khusus untuk mencari berdasarkan email
            $response = Http::withToken($this->token)
                ->timeout(10)
                ->retry(2, 1000)
                ->get($this->baseUrl . '/api/peserta', [
                    'email' => $email
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Jika response adalah array, cari berdasarkan email
                if (is_array($data)) {
                    foreach ($data as $peserta) {
                        if ($peserta['email'] === $email) {
                            $fotoUrl = $peserta['foto_url'] ?? '';
                            if (!empty($fotoUrl) && !filter_var($fotoUrl, FILTER_VALIDATE_URL)) {
                                $fotoUrl = '';
                            }
                            
                            return [
                                'id' => $peserta['id'] ?? '',
                                'nama' => $peserta['nama'] ?? '',
                                'email' => $peserta['email'] ?? '',
                                'jenis_kelamin' => $peserta['jenis_kelamin'] ?? '',
                                'foto_url' => $fotoUrl,
                                'status_seleksi' => $peserta['status_seleksi'] ?? '',
                            ];
                        }
                    }
                }
            }

            // Jika tidak ditemukan dengan endpoint khusus, coba cari di semua data
            $allPeserta = $this->getAllPeserta();
            foreach ($allPeserta as $peserta) {
                if ($peserta['email'] === $email) {
                    return [
                        'id' => $peserta['id'] ?? '',
                        'nama' => $peserta['nama'] ?? '',
                        'email' => $peserta['email'] ?? '',
                        'jenis_kelamin' => $peserta['jenis_kelamin'] ?? '',
                        'foto_url' => $peserta['foto_url'] ?? '',
                        'status_seleksi' => $peserta['status_seleksi'] ?? '',
                    ];
                }
            }

            return null;

        } catch (\Exception $e) {
            \Log::error('PMB API getPesertaByEmail error', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            
            return null;
        }
    }

    /**
     * Test koneksi ke API PMB
     */
    public function testConnection()
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(5)
                ->get($this->baseUrl . '/health');

            return [
                'connected' => $response->successful(),
                'status' => $response->status(),
                'response_time' => $response->handlerStats()['total_time'] ?? 0
            ];

        } catch (\Exception $e) {
            return [
                'connected' => false,
                'error' => $e->getMessage(),
                'response_time' => 0
            ];
        }
    }


} 