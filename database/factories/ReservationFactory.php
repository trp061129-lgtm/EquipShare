<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 month', '+1 month');
        $endDate = (clone $startDate)->modify('+' . fake()->numberBetween(1, 7) . ' days');

        return [
            'user_id' => User::factory(),
            'serial_number' => fn () => Equipment::factory()->create()->serial_number,
            'requested_start_date' => $startDate,
            'requested_end_date' => $endDate,
            'status' => fake()->randomElement(['pending', 'approved', 'rejected', 'canceled']),
            'notes' => fake()->optional()->randomElement([
                'Para a aula prática da próxima semana.',
                'Defesa de dissertação de mestrado.',
                'Saída de campo com a turma do 2.º ano.',
                'Gravação de entrevistas para o trabalho de grupo.',
                'Apresentação num seminário do departamento.',
                'Recolha de amostras para o projeto de licenciatura.',
            ])
        ];
    }
}
