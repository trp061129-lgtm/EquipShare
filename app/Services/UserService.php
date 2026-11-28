<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserService
{
    /**
     * Create or update a user with the given data.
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
     * Update an existing user.
     */
    public function updateUser(User $user, array $data): void
    {
        $updates = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        // Update password only if provided
        if (!empty($data['password'])) {
            $updates['password'] = Hash::make($data['password']);
        }

        $user->update($updates);
    }

    /**
     * Get the default role for newly created users.
     */
    private function getDefaultRole(): string
    {
        return 'user';
    }
}