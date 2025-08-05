<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaceLog;
use Inertia\Inertia;

class FaceLogController extends Controller
{
    public function index()
    {
        $logs = FaceLog::with('student')
            ->latest()
            ->paginate(20);
            

        // Statistik real-time
        $total = FaceLog::count();
        $match = FaceLog::where('match', true)->count();
        $mismatch = FaceLog::where('match', false)->count();
        $today = FaceLog::whereDate('created_at', today())->count();
        $thisWeek = FaceLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();

        return Inertia::render('Admin/FaceLogs/Index', [
            'logs' => $logs,
            'stats' => [
                'total' => $total,
                'match' => $match,
                'mismatch' => $mismatch,
                'today' => $today,
                'this_week' => $thisWeek,
                'match_percentage' => $total > 0 ? round(($match / $total) * 100, 2) : 0
            ]
        ]);
    }
}
