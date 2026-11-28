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
}
