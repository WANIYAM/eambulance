<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambulance extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_number', 'type', 'equipment_level', 'current_status', 'cost', 'image'
    ];
    public function drivers()
{
    return $this->hasMany(Driver::class);
}

}
