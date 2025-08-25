<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        return view('home.index'); // public landing page
    }

    public function emergency()
    {
        return view('guest.request'); // emergency request form
    }

    public function firstAid()
    {
        return view('guest.firstaid'); // first aid info page
    }
    public function create()
{
    return view('guest.request'); // show form
}

public function store(Request $request)
{
    $data = $request->validate([
        'name'           => 'required|string|max:100',
        'phone'          => 'required|string|max:20',
        'pickup_address' => 'required|string|max:255',
        'hospital_name'  => 'required|string|max:255',
        'type'           => 'required|in:emergency,non_emergency',
        'critical_info'  => 'nullable|string|max:500',
    ]);

    // Add extra fields for guest
    $data['guest_flag'] = 1; // mark as guest request
    $data['user_id'] = null;
    $data['status'] = 'pending';

    $emergencyRequest = \App\Models\EmergencyRequest::create($data);

    return redirect()->route('guest.request.confirmation', $emergencyRequest->id);
}


public function confirmation($id)
{
    $request = \App\Models\EmergencyRequest::findOrFail($id);
    return view('guest.confirmation', compact('request'));
}
public function track()
{
    return view('guest.track');
}

public function find(Request $request)
{
    $data = $request->validate([
        'id' => 'required|integer',
        'phone' => 'required|string',
    ]);

    $requestData = \App\Models\EmergencyRequest::where('id', $data['id'])
        ->where('phone', $data['phone'])
        ->where('guest_flag', 1)
        ->first();

    if (!$requestData) {
        return back()->with('error', 'No request found.');
    }

    return view('guest.track_result', compact('requestData'));
}


}
