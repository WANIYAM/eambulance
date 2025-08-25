<?php

namespace App\Http\Controllers;

use App\Models\EmergencyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyRequestController extends Controller
{
    public function create()
    {
        return view('emergency.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'phone'          => 'required|string|max:30',
            'pickup_address' => 'required|string|max:255',
            'hospital_name'  => 'required|string|max:255',
            'type'           => 'required|in:emergency,non_emergency',
        ]);

        EmergencyRequest::create([
            'user_id'        => auth()->id(),
            'name'           => null,
            'phone'          => $data['phone'],
            'pickup_address' => $data['pickup_address'],
            'hospital_name'  => $data['hospital_name'],
            'type'           => $data['type'],
            'status'         => 'pending',
            'guest_flag'     => false,
            'driver_id'      => null,
        ]);

        return redirect()->route('emergency.request')->with('success','Request submitted!');
    }

    public function myRequests()
    {
        $requests = EmergencyRequest::with('driver')
                    ->where('user_id', auth()->id())
                    ->latest()->get();

        return view('emergency.my-requests', compact('requests'));
    }
}
