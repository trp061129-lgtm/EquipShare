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
}
