<?php
namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ambulance;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    // Show all drivers (admin dashboard)
    public function index()
    {
        $drivers = Driver::with('ambulance')->get(); // eager load ambulance
        return view('admin.drivers.index', compact('drivers'));
    }

    // Show create form
    public function create()
    {
        $ambulances = Ambulance::all();
        return view('admin.drivers.create', compact('ambulances'));
    }

    // Store new driver
    public function store(Request $request)
{
    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'phone'         => 'required|string|max:20',
        'email'         => 'nullable|email|max:255',
        'certification' => 'nullable|string|max:255',
        'ambulance_id'  => 'nullable|exists:ambulances,id',
    ]);

    Driver::create($validated);

    return redirect()->route('admin.drivers.index')->with('success', 'Driver added successfully.');
}
    // Show edit form
    public function edit(Driver $driver)
    {
        $ambulances = Ambulance::all();
        return view('admin.drivers.edit', compact('driver', 'ambulances'));
    }

    // Update driver
    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'nullable|email',
            'certification' => 'nullable|string|max:255',
            'ambulance_id'  => 'nullable|exists:ambulances,id',
        ]);

        $driver->update($request->all());

        return redirect()->route('admin.drivers.index')
                         ->with('success', 'Driver updated successfully');
    }

    // Delete driver
    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('admin.drivers.index')
                         ->with('success', 'Driver deleted successfully');
    }

    // Public site - show drivers
    public function showAll()
    {
        $drivers = Driver::with('ambulance')->get();
        return view('home.drivers', compact('drivers'));
    }
    // DriverRequestController.php
public function allMedicalProfiles() {
    $driver = auth()->user()->driver; // get logged-in driver
    if(!$driver) {
        return redirect()->back()->with('error', 'You are not assigned as a driver yet.');
    }

    $requests = EmergencyRequest::with('user.medicalProfile')
        ->where('driver_id', $driver->id)
        ->get();

    return view('driver.medical-info-list', compact('requests'));
}

}
