<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'returned_at',
        'condition_on_return',
        'observations',
        'received_by_user_id',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    // Utilizador (Admin) que recebeu o equipamento de volta
    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }

    // Condição na devolução como aparece na interface
    public function conditionLabel(): string
    {
        return match ($this->condition_on_return) {
            'good' => 'Bom estado',
            'maintenance' => 'Precisa de manutenção',
            'damaged' => 'Danificado',
            default => (string) $this->condition_on_return,
        };
    }

    // Classe CSS da condição (definida em public/css/equipshare.css)
    public function conditionClass(): string
    {
        return match ($this->condition_on_return) {
            'good' => 'es-estado es-estado-disponivel',
            'maintenance' => 'es-estado es-estado-pendente',
            'damaged' => 'es-estado es-estado-manutencao',
            default => 'es-estado es-estado-indisponivel',
        };
    }

    protected function casts(): array
    {
        return [
            'returned_at' => 'datetime',
        ];
    }
}
