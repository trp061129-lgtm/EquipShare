<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Database\Factories\EquipmentFactory;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Cria cada equipamento do catálogo da Universidade dos Açores uma vez,
     * com números de série sequenciais por categoria (ex.: UAC-AV-001).
     */
    public function run(): void
    {
        $counters = [];

        foreach (EquipmentFactory::CATALOGUE as $item) {
            $counters[$item['code']] = ($counters[$item['code']] ?? 0) + 1;

            Equipment::create([
                'name' => $item['name'],
                'description' => $item['description'],
                'serial_number' => sprintf('UAC-%s-%03d', $item['code'], $counters[$item['code']]),
                'category' => $item['category'],
                'status' => 'available',
                'image' => null,
            ]);
        }
    }
}
