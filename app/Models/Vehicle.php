<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'prefix',
        'plate',
        'model',
        'chassis',
        'vehicle_type',
        'capacity',
        'company',
        'year',
        'amenities',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array',
            'capacity' => 'integer',
            'year' => 'integer',
        ];
    }
}