<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Unavailability;
use App\Services\EquipmentService;
use Illuminate\Database\Seeder;

class UnavailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $equipments = Equipment::inRandomOrder()->take(3)->get();

        foreach ($equipments as $equipment) {
            Unavailability::factory()->create([
                'serial_number' => $equipment->serial_number,
            ]);

            // Fica em manutenção só se a indisponibilidade estiver em vigor
            app(EquipmentService::class)->refreshStatus($equipment);
        }
    }
}
