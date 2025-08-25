<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\User;
use App\Models\EmergencyRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $ambulanceCount = Ambulance::count();
        $driverCount = User::where('role', 'driver')->count(); // adjust if drivers are stored differently
        $requestCount = EmergencyRequest::count();
        $userCount = User::count();

        // Ambulance status breakdown
        $statusCounts = [
            'available' => Ambulance::where('current_status', 'available')->count(),
            'busy' => Ambulance::where('current_status', 'busy')->count(),
            'maintenance' => Ambulance::where('current_status', 'maintenance')->count(),
        ];

        // Requests per day (last 7 days)
        $requestsPerDay = EmergencyRequest::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->pluck('total', 'date')
            ->reverse();

        // Recent 5 requests
        $recentRequests = EmergencyRequest::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'ambulanceCount',
            'driverCount',
            'requestCount',
            'userCount',
            'statusCounts',
            'requestsPerDay',
            'recentRequests'
        ));
    }
}
