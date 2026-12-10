<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'user_id',
        'serial_number',
        'borrowed_at',
        'expected_return_at',
        'status',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'serial_number', 'serial_number');
    }

    // Relação: Um empréstimo pode ter um registo de devolução associado
    public function devolution()
    {
        return $this->hasOne(Devolution::class);
    }

    // Nome do estado como aparece na interface
    public function statusLabel(): string
    {
        return match ($this->status) {
            'active' => 'A decorrer',
            'overdue' => 'Em atraso',
            'returned' => 'Devolvido',
            default => (string) $this->status,
        };
    }

    // Classe CSS do estado (definida em public/css/equipshare.css)
    public function statusClass(): string
    {
        return match ($this->status) {
            'active' => 'es-estado es-estado-emprestado',
            'overdue' => 'es-estado es-estado-manutencao',
            'returned' => 'es-estado es-estado-disponivel',
            default => 'es-estado es-estado-indisponivel',
        };
    }

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'expected_return_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'overdue_notified_at' => 'datetime',
        ];
    }
}
