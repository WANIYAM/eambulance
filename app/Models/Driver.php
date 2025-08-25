<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = ['user_id','name','phone','email','certification','ambulance_id'];

    public function user(){ return $this->belongsTo(User::class); }
    public function ambulance(){ return $this->belongsTo(Ambulance::class); }
    public function requests(){ return $this->hasMany(EmergencyRequest::class); }
}
