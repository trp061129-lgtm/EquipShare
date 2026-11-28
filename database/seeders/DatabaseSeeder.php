<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            EquipmentSeeder::class,
            UnavailabilitySeeder::class,
            ReservationSeeder::class,
            LoanSeeder::class,
            DevolutionSeeder::class,
        ]);
    }
}
