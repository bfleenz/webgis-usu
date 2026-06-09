<?php

namespace App\Http\Controllers;

use App\Models\WorshipPlace;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPlaces = WorshipPlace::where('is_active', true)->count();
        $statistics = WorshipPlace::getStatistics();
        $recentPlaces = WorshipPlace::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $recentActivities = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Koordinat USU untuk center map
        $usuCenter = [
            'latitude' => 3.5687,
            'longitude' => 98.6572
        ];

        return view('dashboard', compact(
            'totalPlaces',
            'statistics',
            'recentPlaces',
            'recentActivities',
            'usuCenter'
        ));
    }
}
