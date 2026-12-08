<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DevolutionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'loan_id' => Loan::factory(),
            'returned_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'condition_on_return' => fake()->randomElement(['good', 'damaged', 'maintenance']),
            'observations' => fake()->optional()->randomElement([
                'Devolvido completo e limpo.',
                'Falta o cabo de alimentação; o requisitante fica de o entregar.',
                'Mala de transporte com o fecho estragado.',
                'Bateria entregue descarregada.',
                'Ligeiros riscos na caixa, sem efeito no funcionamento.',
            ]),
            'received_by_user_id' => User::factory()->admin()
        ];
    }
}
