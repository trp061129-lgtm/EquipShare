<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $equipments = Equipment::all();

        for ($i = 0; $i < 10; $i++) {
            Reservation::factory()->create([
                'user_id' => $users->random()->id,
                'serial_number' => $equipments->random()->serial_number,
            ]);
        }
    }
}
