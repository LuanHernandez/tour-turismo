<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TripApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_lists_all_trips_as_json(): void
    {
        $this->getJson('/api/trips')->assertOk()->assertExactJson(['data' => []]);

        $vehicle = Vehicle::create([
            'name' => 'Ônibus', 'prefix' => 'BUS-001', 'plate' => 'ABC1D23',
            'model' => 'Paradiso', 'vehicle_type' => 'Ônibus', 'capacity' => 46, 'year' => 2025,
        ]);
        $driver = Driver::create([
            'name' => 'Motorista', 'cpf' => '12345678901', 'cnh_number' => '12345678900',
            'cnh_category' => 'D', 'cnh_expires_at' => now()->addYear(),
        ]);
        $base = [
            'origin' => 'Pelotas', 'destination' => 'Gramado', 'trip_rule' => 'Turismo',
            'departure_at' => now()->addDay(), 'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id, 'ticket_price' => 100, 'passenger_count' => 10,
        ];
        $first = Trip::create($base + ['name' => 'Viagem 1']);
        $second = Trip::create($base + ['name' => 'Viagem 2']);

        $this->getJson('/api/trips')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $first->id)
            ->assertJsonPath('data.1.id', $second->id)
            ->assertJsonPath('data.0.origin', 'Pelotas');
    }
}
