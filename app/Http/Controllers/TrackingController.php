<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        // Dummy ambulances (instead of DB)
        $ambulances = [
            [
                'id' => 1,
                'plate_number' => 'ABC-123',
                'driver_name' => 'Ali Khan',
                'phone' => '03001234567',
                'type' => 'Basic Life Support',
                'status' => 'available',
                'latitude' => 31.5204,  // Lahore
                'longitude' => 74.3587,
            ],
            [
                'id' => 2,
                'plate_number' => 'XYZ-789',
                'driver_name' => 'Ahmed Raza',
                'phone' => '03007654321',
                'type' => 'Advanced Life Support',
                'status' => 'on_call',
                'latitude' => 31.4504,
                'longitude' => 74.3557,
            ]
        ];

        return view('tracking.index', compact('ambulances'));
    }
}
