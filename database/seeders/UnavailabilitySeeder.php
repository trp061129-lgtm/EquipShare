<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Unavailability;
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

            // Atualiza o estado do equipamento se a indisponibilidade estiver ativa
            $equipment->update(['status' => 'maintenance']);
        }
    }
}
