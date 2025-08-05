<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PmbApiService;
use Inertia\Inertia;

class PesertaPmbController extends Controller
{
    public function index(PmbApiService $pmbApiService)
    {
        // Gunakan API real PMB
        try {
            $peserta = $pmbApiService->getAllPeserta();
            $stats = $pmbApiService->getStats();

            // Tampilkan SEMUA data PMB tanpa pagination
            return Inertia::render('Admin/PesertaPmb/Index', [
                'peserta' => $peserta, // Semua data
                'stats' => $stats,
                'api_status' => 'connected',
                'total_peserta' => count($peserta),
                'show_all_data' => true
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in PesertaPmbController', [
                'error' => $e->getMessage()
            ]);

            return Inertia::render('Admin/PesertaPmb/Index', [
                'peserta' => [],
                'stats' => ['total_peserta' => 0, 'total_peserta_lolos' => 0],
                'api_status' => 'error',
                'error_message' => 'Tidak dapat terhubung ke API PMB. Silakan coba lagi nanti.',
                'total_peserta' => 0,
                'show_all_data' => true
            ]);
        }
    }
} 