<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;

class AmbulanceMapController extends Controller
{
    public function index()
    {
        // Fetch all ambulances with their locations
        $ambulances = Ambulance::select('id', 'name', 'driver_name', 'latitude', 'longitude', 'status')->get();

        return view('admin.ambulances.map', compact('ambulances'));
    }
    public function show($id)
    {
        $ambulance = Ambulance::findOrFail($id);
        return view('admin.ambulances.show', compact('ambulance'));
    }

}
