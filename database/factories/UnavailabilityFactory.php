<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnavailabilityFactory extends Factory
{
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-2 months', 'now');
        return [
            'serial_number' => fn () => Equipment::factory()->create()->serial_number,
            'reason' => fake()->randomElement(['maintenance', 'damaged', 'cleaning', 'inspection']),
            'description' => fake()->sentence(),
            'start_date' => $startDate,
            'end_date' => fake()->optional(0.7)->dateTimeBetween($startDate, '+2 weeks')
        ];
    }
}
