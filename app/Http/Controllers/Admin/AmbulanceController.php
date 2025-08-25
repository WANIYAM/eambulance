<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;  

use Illuminate\Http\Request;
use App\Models\Ambulance;
use Illuminate\Support\Facades\Storage;

class AmbulanceController extends Controller
{
    // Show all ambulances
    public function index()
    {
        $ambulances = Ambulance::all();
        return view('admin.ambulances.index', compact('ambulances'));
    }

    // Show form for creating
    public function create()
    {
        return view('admin.ambulances.create');
    }

    // Store new ambulance
    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_number' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'equipment_level' => 'required|string|max:50',
            'cost' => 'required|numeric',
            'current_status' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('ambulances', 'public');
        }

        Ambulance::create($data);

        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance added successfully.');
    }

    // Edit form
    public function edit(Ambulance $ambulance)
    {
        return view('admin.ambulances.edit', compact('ambulance'));
    }

    // Update
    public function update(Request $request, Ambulance $ambulance)
    {
        $data = $request->validate([
            'vehicle_number' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'equipment_level' => 'required|string|max:50',
            'cost' => 'required|numeric',
            'current_status' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // delete old if exists
            if ($ambulance->image) {
                Storage::disk('public')->delete($ambulance->image);
            }
            $data['image'] = $request->file('image')->store('ambulances', 'public');
        }

        $ambulance->update($data);

        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance updated successfully.');
    }

    // Delete
    public function destroy(Ambulance $ambulance)
    {
        if ($ambulance->image) {
            Storage::disk('public')->delete($ambulance->image);
        }

        $ambulance->delete();

        return redirect()->route('admin.ambulances.index')->with('success', 'Ambulance deleted successfully.');
    }
}
