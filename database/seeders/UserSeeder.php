<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Criar Utilizador Administrador Principal
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@equipshare.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Criar Utilizador de Teste Comum
        User::create([
            'name' => 'Utilizador Teste',
            'email' => 'user@equipshare.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Criar mais 10 utilizadores aleatórios
        User::factory(10)->create();
    }
}
