<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmergencyRequest;
use App\Models\Ambulance;

class DispatchControlController extends Controller
{
    public function index()
    {
        // Fetch all active requests (assigned/in_progress)
        $requests = EmergencyRequest::whereIn('status', ['assigned', 'in_progress'])
            ->with('ambulance')
            ->get();

        // Get ambulances linked to requests
        $ambulances = $requests->map(fn($req) => $req->ambulance)->filter()->values();

        return view('dispatch.control', compact('requests', 'ambulances'));
    }
}
