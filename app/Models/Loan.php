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

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'expected_return_at' => 'datetime',
        ];
    }
}
