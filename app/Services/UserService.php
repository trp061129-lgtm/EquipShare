<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserService
{
    /**
     * Create a new user (registration) with the default role.
     */
    public function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $this->getDefaultRole(),
        ]);
    }

    /**
     * Get the default role for newly created users.
     */
    private function getDefaultRole(): string
    {
        return 'user';
    }
}