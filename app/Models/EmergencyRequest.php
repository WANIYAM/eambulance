<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyRequest extends Model
{
    protected $fillable = [
        'user_id','name','phone','pickup_address','hospital_name','type','status','guest_flag','driver_id'
    ];

    public function user(){ return $this->belongsTo(User::class); }
    public function driver(){ return $this->belongsTo(Driver::class); }
    // app/Models/EmergencyRequest.php



public function medicalProfile()
{
    return $this->hasOneThrough(
        \App\Models\MedicalProfile::class, // final model
        \App\Models\User::class,           // intermediate model
        'id',                              // users.id (foreign key on users)
        'user_id',                         // medical_profiles.user_id
        'user_id',                         // emergency_requests.user_id
        'id'                               // users.id
    );
}
public function dashboard()
{
    $requests = EmergencyRequest::where('user_id', auth()->id())->get();
    return view('user.dashboard', compact('requests'));
}
 public function ambulance()
    {
        return $this->belongsTo(Ambulance::class);  // ✅ not App\Models\App\Models
    }


}
