<?php
namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;   // 👈 this is missing
use App\Models\Driver;
use App\Models\EmergencyRequest;
class EmergencyRequestController extends Controller
{
    public function index()
    {
        // find the Driver record linked to this user
        $driver = Driver::where('user_id', auth()->id())->firstOrFail();

        $requests = EmergencyRequest::where('driver_id', $driver->id)
                    ->latest()->get();

        return view('driver.requests', compact('requests','driver'));
    }
}
