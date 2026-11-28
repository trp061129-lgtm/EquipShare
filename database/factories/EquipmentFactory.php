<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                    'Projetor Epson Full HD',
                    'Câmara Canon EOS R6',
                    'Portátil Dell XPS 15',
                    'Microfone Sem Fios Rode',
                    'Mesa de Mistura Yamaha',
                    'Tripé Manfrotto Professional',
                    'Kit Iluminação LED Neewer'
                ]) . ' ' . fake()->bothify('##??'),
            'description' => fake()->paragraph(),
            'serial_number' => fake()->unique()->bothify('SN-#####-????'),
            'category' => fake()->randomElement(['Audiovisual', 'Informática', 'Som', 'Iluminação']),
            'status' => 'available',
            'image' => null
        ];
    }
}
