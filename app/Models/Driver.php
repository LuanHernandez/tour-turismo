<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'registration_number',
        'cpf',
        'cnh_number',
        'cnh_category',
        'cnh_expires_at',
        'phone',
        'email',
    ];

    protected function casts(): array
    {
        return [
            'cnh_expires_at' => 'date',
        ];
    }
}
