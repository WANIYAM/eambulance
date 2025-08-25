<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class AmbulanceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ambulances')->insert([
            [
                'vehicle_number' => 'AMB-101',
                'type' => 'Basic Life Support Ambulance',
                'equipment_level' => 'basic',
                'current_status' => 'available',
                'cost' => 2000.00,
                'image' => 'ambulances/basic.jpg',
            ],
            [
                'vehicle_number' => 'AMB-202',
                'type' => 'Advanced Cardiac Ambulance',
                'equipment_level' => 'advanced',
                'current_status' => 'available',
                'cost' => 5000.00,
                'image' => 'ambulances/cardiac.jpg',
            ],
            [
                'vehicle_number' => 'AMB-303',
                'type' => 'ICU Ambulance',
                'equipment_level' => 'advanced',
                'current_status' => 'maintenance',
                'cost' => 8000.00,
                'image' => 'ambulances/icu.jpg',
            ],
        ]);
    }
}
