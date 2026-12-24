<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vehicle extends Model
{
    use HasFactory;

    public static function isRetiredAmenity(string $amenity): bool
    {
        return Str::lower(Str::ascii(trim($amenity))) === 'reclinacao';
    }

    protected $fillable = [
        'name',
        'prefix',
        'plate',
        'model',
        'chassis',
        'vehicle_type',
        'seat_type',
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
