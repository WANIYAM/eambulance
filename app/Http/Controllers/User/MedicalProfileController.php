<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MedicalProfile;

class MedicalProfileController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->medicalProfile;
        return view('user.medical_profile', compact('profile'));
    }

    public function store(Request $request)
    {
       $data = $request->validate([
    'age' => 'nullable|integer|min:0|max:120',
    'gender' => 'nullable|string|max:10',
    'blood_group' => 'nullable|string|max:5',
    'allergies' => 'nullable|string',
    'chronic_conditions' => 'nullable|string',
    'medications' => 'nullable|string',
    'emergency_contact' => 'nullable|string|max:255',
]);

        $profile = auth()->user()->medicalProfile;

        if ($profile) {
            $profile->update($data);
        } else {
            $data['user_id'] = auth()->id();
            MedicalProfile::create($data);
        }

        return redirect()->back()->with('success', 'Medical profile updated!');
    }
     public function show()
    {
        $medicalProfile = auth()->user()->medicalProfile;

        return view('user.medical-info', compact('medicalProfile'));
    }


    // Show the form
    public function edit()
    {
        $medicalProfile = auth()->user()->medicalProfile;
        return view('user.medical-info-form', compact('medicalProfile'));
    }

    public function update(Request $request, $id)
{
    $medicalProfile = MedicalProfile::findOrFail($id);

    $medicalProfile->update([
        'gender' => $request->gender,
        'age' => $request->age,
        'blood_group' => $request->blood_group,
        'allergies' => $request->allergies,
        'chronic_conditions' => $request->chronic_conditions,
        'medications' => $request->medications,
        'emergency_contact' => $request->emergency_contact,
    ]);

    // Redirect back with success message
    return redirect()->route('medical-profiles.show', $medicalProfile->id)
                     ->with('success', 'Medical info updated successfully!');
}

}


