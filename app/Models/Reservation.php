<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'serial_number',
        'requested_start_date',
        'requested_end_date',
        'status',
        'notes',
    ];

    // Relação: Uma reserva pertence a um utilizador
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relação: Uma reserva pertence a um equipamento
    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'serial_number', 'serial_number');
    }

    // Relação: Uma reserva aprovada pode dar origem a um empréstimo
    public function loan()
    {
        return $this->hasOne(Loan::class);
    }

    // Estado como aparece na interface (uma reserva aprovada com empréstimo já foi levantada)
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Pendente',
            'approved' => $this->loan ? 'Levantada' : 'Aprovada',
            'canceled' => 'Cancelada',
            'rejected' => 'Rejeitada',
            default => (string) $this->status,
        };
    }

    // Classe CSS do estado (definida em public/css/equipshare.css)
    public function statusClass(): string
    {
        return match ($this->status) {
            'pending' => 'es-estado es-estado-pendente',
            'approved' => $this->loan ? 'es-estado es-estado-emprestado' : 'es-estado es-estado-disponivel',
            'rejected' => 'es-estado es-estado-manutencao',
            default => 'es-estado es-estado-indisponivel',
        };
    }

    protected function casts(): array
    {
        return [
            'requested_start_date' => 'datetime',
            'requested_end_date' => 'datetime',
        ];
    }
}
