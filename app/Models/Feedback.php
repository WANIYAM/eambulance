<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = ['request_id', 'user_id', 'rating', 'comments'];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function request()
{
    return $this->belongsTo(EmergencyRequest::class, 'request_id');
}

}
