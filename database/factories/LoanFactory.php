<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        $borrowedAt = fake()->dateTimeBetween('-2 months', 'now');
        $expectedReturn = (clone $borrowedAt)->modify('+' . fake()->numberBetween(2, 10) . ' days');

        return [
            'reservation_id' => null,
            'user_id' => User::factory(),
            'serial_number' => fn () => Equipment::factory()->create()->serial_number,
            'borrowed_at' => $borrowedAt,
            'expected_return_at' => $expectedReturn,
            'status' => fake()->randomElement(['active', 'returned', 'overdue'])
        ];
    }
}
