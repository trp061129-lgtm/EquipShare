<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'equipment';

    // Campos que podem ser preenchidos via formulário/controller
    protected $fillable = [
        'name',
        'description',
        'serial_number',
        'category',
        'status',
        'image',
    ];

    // As tabelas relacionadas usam o serial_number como chave estrangeira

    // Relação: Um equipamento tem várias reservas
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'serial_number', 'serial_number');
    }

    // Relação: Um equipamento tem vários empréstimos
    public function loans()
    {
        return $this->hasMany(Loan::class, 'serial_number', 'serial_number');
    }

    // Relação: Um equipamento tem vários períodos de indisponibilidade
    public function unavailabilities()
    {
        return $this->hasMany(Unavailability::class, 'serial_number', 'serial_number');
    }

    // Relação: Devoluções do equipamento (através dos empréstimos)
    public function devolutions()
    {
        return $this->hasManyThrough(
            Devolution::class,
            Loan::class,
            'serial_number', // FK em loans
            'loan_id',       // FK em devolutions
            'serial_number', // chave local em equipment
            'id'             // chave local em loans
        );
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
