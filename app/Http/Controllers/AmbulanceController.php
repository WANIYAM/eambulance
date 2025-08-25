<?php
namespace App\Http\Controllers;

use App\Models\Ambulance;
use Illuminate\Http\Request;

class AmbulanceController extends Controller
{
    public function index()
    {
        // Only show available ambulances to public
        $ambulances = Ambulance::where('current_status', 'available')->get();
        return view('ambulances.public', compact('ambulances'));
    }
}
