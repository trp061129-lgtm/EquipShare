<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\TwoFactorCode;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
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
        'password',
        'role',
        'two_factor_enabled',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_code',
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
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',
            'two_factor_expires_at' => 'datetime',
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

    /**
     * 2FA: gera um código de 6 dígitos válido por 10 minutos e envia-o por email.
     * Um novo código substitui o anterior.
     */
    public function sendTwoFactorCode(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'two_factor_code' => Hash::make($code),
            'two_factor_expires_at' => now()->addMinutes(10),
        ])->save();

        $this->notify(new TwoFactorCode($code));
    }

    // 2FA: verifica o código; se estiver certo, apaga-o para não ser reutilizado
    public function verifyTwoFactorCode(?string $code): bool
    {
        if (!$code || !$this->two_factor_code || !$this->two_factor_expires_at || $this->two_factor_expires_at->isPast()) {
            return false;
        }

        if (!Hash::check($code, $this->two_factor_code)) {
            return false;
        }

        $this->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        return true;
    }

    // Gestor/Técnico: trata das devoluções e das indisponibilidades
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }
}
