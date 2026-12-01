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

    protected function casts(): array
    {
        return [
            'returned_at' => 'datetime',
        ];
    }
}
