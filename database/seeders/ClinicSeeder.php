<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Doctor;
use App\Models\Inventory;
use App\Models\User;

class ClinicSeeder extends Seeder
{
    public function run(): void
    {
        // Create an Admin user so you can actually log in[cite: 12]
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@clinic.com',
        ]);

        // Create Rooms[cite: 11]
        Room::create(['room_name' => 'Consultation Room 1', 'type' => 'General']);
        Room::create(['room_name' => 'Dental Suite', 'type' => 'Specialized']);

        // Create Doctors with the required rates[cite: 11]
        Doctor::create([
            'name' => 'Dr. Arisato',
            'specialization' => 'General Physician',
            'base_rate' => 500.00,
            'specialized_rate' => 800.00,
            'status' => 'Available',
            'schedule' => json_encode(['Mon', 'Wed', 'Fri'])
        ]);

        // Create Supplies[cite: 11, 12]
        Inventory::create(['item_name' => 'Surgical Gloves', 'stock_level' => 100, 'min_threshold' => 10]);
        Inventory::create(['item_name' => 'Face Masks', 'stock_level' => 5, 'min_threshold' => 20]);
    }
}