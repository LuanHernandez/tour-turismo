<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TripListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_trips_can_be_filtered_by_status_and_search(): void
    {
        $vehicle = Vehicle::create([
            'name' => 'Ônibus Executivo', 'prefix' => 'BUS-001', 'plate' => 'ABC1D23',
            'model' => 'Paradiso', 'vehicle_type' => 'Ônibus', 'capacity' => 46, 'year' => 2025,
        ]);
        $driver = Driver::create([
            'name' => 'Motorista Teste', 'cpf' => '12345678901', 'cnh_number' => '12345678900',
            'cnh_category' => 'D', 'cnh_expires_at' => now()->addYear(),
        ]);
        $base = [
            'origin' => 'Pelotas', 'destination' => 'Porto Alegre', 'trip_rule' => 'Normal',
            'vehicle_id' => $vehicle->id, 'driver_id' => $driver->id,
            'ticket_price' => 100, 'passenger_count' => 10,
        ];
        $future = Trip::create($base + [
            'name' => 'Viagem futura', 'departure_at' => now()->addDay(), 'arrival_at' => now()->addDays(2),
        ]);
        Trip::create($base + [
            'name' => 'Viagem encerrada', 'departure_at' => now()->subDays(2), 'arrival_at' => now()->subDay(),
            'status' => 'finished',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('trips.index', ['q' => 'BUS-001', 'status' => 'in_progress']))
            ->assertOk()
            ->assertViewHas('trips', fn ($trips) => $trips->count() === 1 && $trips->first()->name === 'Viagem futura');

        $this->get(route('trips.edit', $future))
            ->assertOk()
            ->assertSee('Nome da viagem:')
            ->assertSee('Matrícula:');

        $this->put(route('trips.update', $future), $base + [
            'name' => 'Viagem futura',
            'departure_date' => $future->departure_at->format('Y-m-d'),
            'departure_time' => $future->departure_at->format('H:i'),
            'arrival_at' => $future->arrival_at->format('Y-m-d\TH:i'),
            'status' => 'cancelled',
        ])->assertRedirect(route('trips.index'));

        $this->assertSame('cancelled', $future->fresh()->effectiveStatus());
        $this->get(route('trips.index', ['status' => 'cancelled']))
            ->assertOk()
            ->assertViewHas('trips', fn ($trips) => $trips->count() === 1 && $trips->first()->id === $future->id);
        $this->get(route('trips.index', ['q' => 'Viagem futura', 'status' => 'in_progress']))
            ->assertViewHas('trips', fn ($trips) => $trips->isEmpty());

        $this->post(route('trips.store'), $base + [
            'name' => 'Viagem sem chegada',
            'status' => 'in_progress',
            'departure_date' => now()->addDays(3)->format('Y-m-d'),
            'departure_time' => '10:30',
        ])->assertRedirect(route('trips.index'));
        $this->assertNull(Trip::where('name', 'Viagem sem chegada')->firstOrFail()->arrival_at);
    }
}
