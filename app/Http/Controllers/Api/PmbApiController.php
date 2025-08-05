<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PmbApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PmbApiController extends Controller
{
    protected $pmbApiService;

    public function __construct(PmbApiService $pmbApiService)
    {
        $this->pmbApiService = $pmbApiService;
    }

    /**
     * Get all PMB participants
     */
    public function getAllPeserta(Request $request)
    {
        try {
            // Validate API key
            $apiKey = $request->header('X-API-KEY');
            if ($apiKey !== env('PYTHON_API_KEY', 'rahasia-cbt-123')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 401);
            }

            $peserta = $this->pmbApiService->getAllPeserta();
            
            return response()->json([
                'success' => true,
                'data' => $peserta,
                'total' => count($peserta)
            ]);

        } catch (\Exception $e) {
            Log::error('PMB API Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch PMB data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get PMB participant by email
     */
    public function getPesertaByEmail(Request $request)
    {
        try {
            // Validate API key
            $apiKey = $request->header('X-API-KEY');
            if ($apiKey !== env('PYTHON_API_KEY', 'rahasia-cbt-123')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 401);
            }

            $email = $request->input('email');
            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email parameter is required'
                ], 400);
            }

            $peserta = $this->pmbApiService->getAllPeserta();
            $pesertaByEmail = collect($peserta)->firstWhere('email', $email);

            if (!$pesertaByEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peserta not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $pesertaByEmail
            ]);

        } catch (\Exception $e) {
            Log::error('PMB API Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch PMB data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get PMB statistics
     */
    public function getStats(Request $request)
    {
        try {
            // Validate API key
            $apiKey = $request->header('X-API-KEY');
            if ($apiKey !== env('PYTHON_API_KEY', 'rahasia-cbt-123')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 401);
            }

            $stats = $this->pmbApiService->getStats();
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('PMB API Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch PMB statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test connection to PMB API
     */
    public function testConnection(Request $request)
    {
        try {
            // Validate API key
            $apiKey = $request->header('X-API-KEY');
            if ($apiKey !== env('PYTHON_API_KEY', 'rahasia-cbt-123')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 401);
            }

            $result = $this->pmbApiService->testConnection();
            
            return response()->json([
                'success' => true,
                'message' => 'Connection successful',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            Log::error('PMB API Connection Test Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Connection failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 