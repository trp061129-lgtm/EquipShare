<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unavailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'serial_number',
        'reason',
        'description',
        'start_date',
        'end_date',
    ];

    // Relação: Uma indisponibilidade pertence a um equipamento
    public function equipment()
    {
        return $this->belongsTo(Equipment::class, 'serial_number', 'serial_number');
    }

    // Motivo como aparece na interface
    public function reasonLabel(): string
    {
        return match ($this->reason) {
            'maintenance' => 'Manutenção',
            'damaged' => 'Avaria',
            'lost' => 'Perdido',
            default => (string) $this->reason,
        };
    }

    // Fase em relação a agora: agendada, em curso ou terminada
    public function phaseLabel(): string
    {
        if ($this->start_date->isFuture()) {
            return 'Agendada';
        }

        return ($this->end_date === null || $this->end_date->isFuture()) ? 'Em curso' : 'Terminada';
    }

    public function phaseClass(): string
    {
        return match ($this->phaseLabel()) {
            'Agendada' => 'es-estado es-estado-pendente',
            'Em curso' => 'es-estado es-estado-manutencao',
            default => 'es-estado es-estado-indisponivel',
        };
    }

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }
}
