<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;   // 👈 add this
use App\Models\EmergencyRequest;
use App\Models\Driver;
use App\Models\User; // If you need drivers
use Illuminate\Http\Request; // ✅ Add this

class EmergencyRequestController extends Controller
{
    public function index()
    {
        $requests = EmergencyRequest::with(['user','driver'])->latest()->get();
        $drivers  = Driver::all();

        return view('admin.emergency.index', compact('requests','drivers'));
    }

    public function showAssignForm($id)
    {
        $request = EmergencyRequest::with(['user','driver'])->findOrFail($id);
        $drivers = Driver::all();

        return view('admin.emergency.assign', compact('request','drivers'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
        ]);

        $er = EmergencyRequest::findOrFail($id);
        $er->driver_id = $request->driver_id;
        $er->status    = 'assigned';
        $er->save();

        return redirect()->route('admin.emergency.index')->with('success','Driver assigned!');
    }

    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,assigned,in_progress,completed,cancelled',
    ]);

    $emergencyRequest = EmergencyRequest::findOrFail($id);
    $emergencyRequest->status = $request->status;
    $emergencyRequest->save();

    return redirect()->back()->with('success', 'Status updated successfully.');
}
public function destroy($id)
{
    $request = EmergencyRequest::findOrFail($id);
    $request->delete();

    return redirect()->back()->with('success', 'Emergency request deleted successfully.');
}


}
