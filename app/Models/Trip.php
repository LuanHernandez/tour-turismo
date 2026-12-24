<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trip extends Model
{
    use HasFactory;

    public const STATUS_LABELS = [
        'cancelled' => 'Cancelada',
        'in_progress' => 'Em andamento',
        'finished' => 'Concluída',
    ];

    protected $attributes = [
        'status' => 'in_progress',
    ];

    protected $fillable = [
        'name',
        'trip_rule',
        'origin',
        'destination',
        'departure_at',
        'arrival_at',
        'ticket_price',
        'passenger_count',
        'vehicle_id',
        'driver_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'arrival_at' => 'datetime',
            'ticket_price' => 'decimal:2',
            'passenger_count' => 'integer',
        ];
    }

    public function effectiveStatus(): string
    {
        return array_key_exists($this->status ?? '', self::STATUS_LABELS)
            ? $this->status
            : 'in_progress';
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
