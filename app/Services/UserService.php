<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    /**
     * Cria uma conta local (sem palavra-passe: o login é feito pelo Auth0).
     * O email é guardado em minúsculas para coincidir com o do Auth0.
     */
    public function createUser(array $data, string $role = 'user'): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => mb_strtolower(trim($data['email'])),
            'auth0_id' => $data['auth0_id'] ?? null,
            'email_verified_at' => $data['email_verified_at'] ?? null,
            'avatar_url' => $data['avatar_url'] ?? null,
            'role' => $role,
        ]);
    }
}
