<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'auth0_id',
        'avatar_url',
        'email_verified_at',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'remember_token',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Empréstimos feitos pelo utilizador
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Devoluções dos empréstimos do utilizador
    public function devolutions()
    {
        return $this->hasManyThrough(Devolution::class, Loan::class);
    }

    // Devoluções que este utilizador (admin) recebeu
    public function receivedDevolutions()
    {
        return $this->hasMany(Devolution::class, 'received_by_user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    // Perfil como aparece na interface
    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrador',
            'manager' => 'Gestor/Técnico',
            default => 'Utilizador',
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Gestor/Técnico: trata das devoluções e das indisponibilidades
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }
}
