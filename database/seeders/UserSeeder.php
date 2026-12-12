<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Contas de exemplo: para entrar é preciso uma conta do Auth0 com o mesmo email.
        // Para tornar administradora uma conta real: php artisan equipshare:admin email

        // Criar Utilizador Administrador Principal
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@equipshare.com',
            'role' => 'admin',
        ]);

        // Criar Utilizador de Teste Comum
        User::create([
            'name' => 'Utilizador Teste',
            'email' => 'user@equipshare.com',
            'role' => 'user',
        ]);

        // Criar mais 10 utilizadores aleatórios
        User::factory(10)->create();
    }
}
