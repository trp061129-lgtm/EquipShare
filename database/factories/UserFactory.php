<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            // Nomes portugueses e emails no formato dos estudantes da UAc (número@uac.pt)
            'name' => fake('pt_PT')->firstName() . ' ' . fake('pt_PT')->lastName(),
            'email' => fake()->unique()->numerify('20########') . '@uac.pt',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'user',
            'remember_token' => Str::random(10)
        ];
    }

    // Estado especial para criar Administradores facilmente
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }
}
