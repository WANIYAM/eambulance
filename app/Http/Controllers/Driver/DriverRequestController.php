<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\EmergencyRequest;

class DriverRequestController extends Controller
{
    // List all requests assigned to this driver
 public function index()
{
    $driver = auth()->user()->driver;

if (!$driver) {
    // Redirect or show a message instead of trying to access $driver->id
    return redirect()->route('dashboard')->with('error', 'You are not assigned as a driver.');
}


    // Get all emergency requests assigned to this driver
    $requests = EmergencyRequest::with('user.medicalProfile')
        ->where('driver_id', $driver->id)
        ->get();

    // Return to the driver requests view
    return view('driver.requests', compact('requests'));
}

    // Show medical info for a specific request
    public function medicalInfo($id)
    {
        $request = EmergencyRequest::with('user.medicalProfile')
            ->where('driver_id', auth()->user()->driver->id)
            ->findOrFail($id);

        return view('driver.medical-info', compact('request'));
    }

    // OPTIONAL: show all medical profiles of users assigned to this driver
    public function allMedicalProfiles()
    {
        $requests = EmergencyRequest::with('user.medicalProfile')
            ->where('driver_id', auth()->user()->driver->id)
            ->get();

        return view('driver.all-medical-profiles', compact('requests'));
    }
}
