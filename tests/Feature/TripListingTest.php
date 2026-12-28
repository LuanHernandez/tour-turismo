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

        $this->post(route('trips.store'), $base + [
            'name' => 'Viagem com chegada',
            'status' => 'in_progress',
            'departure_date' => now()->addDays(4)->format('Y-m-d'),
            'departure_time' => '22:30',
            'arrival_time' => '06:15',
        ])->assertRedirect(route('trips.index'))->assertSessionHasNoErrors();
        $this->assertSame('06:15', Trip::where('name', 'Viagem com chegada')->firstOrFail()->arrival_at->format('H:i'));
        $this->assertSame(now()->addDays(5)->format('Y-m-d'), Trip::where('name', 'Viagem com chegada')->firstOrFail()->arrival_at->format('Y-m-d'));

        $this->post(route('trips.store'), $base + [
            'name' => 'Chegada inválida', 'status' => 'in_progress',
            'departure_date' => now()->addDays(4)->format('Y-m-d'), 'departure_time' => '22:30',
            'arrival_time' => '25:00',
        ])->assertSessionHasErrors('arrival_time');

        $this->post(route('trips.store'), $base + [
            'name' => 'Chegada anterior', 'status' => 'in_progress',
            'departure_at' => now()->addDays(4)->format('Y-m-d').'T22:30',
            'arrival_at' => now()->addDays(4)->format('Y-m-d').'T14:20',
        ])->assertSessionHasErrors([
            'arrival_at' => 'O horário previsto de chegada deve ser posterior ao horário de saída.',
        ]);

        $this->post(route('trips.store'), $base + [
            'name' => 'Saída passada', 'status' => 'in_progress',
            'departure_date' => now()->subDay()->format('Y-m-d'), 'departure_time' => '00:00',
        ])->assertSessionHasErrors([
            'departure_at' => 'A data e o horário de saída devem ser iguais ou posteriores ao momento atual.',
        ]);

        $sameDay = Trip::create($base + [
            'name' => 'Alterar saída', 'departure_at' => now()->addDays(6)->format('Y-m-d').' 10:00',
            'arrival_at' => now()->addDays(6)->format('Y-m-d').' 14:20',
        ]);
        $this->put(route('trips.update', $sameDay), $base + [
            'name' => 'Alterar saída', 'status' => 'in_progress',
            'departure_date' => now()->addDays(6)->format('Y-m-d'), 'departure_time' => '22:00',
            'arrival_time' => '14:20',
        ])->assertRedirect(route('trips.index'))->assertSessionHasNoErrors();
        $this->assertSame(now()->addDays(7)->format('Y-m-d'), $sameDay->fresh()->arrival_at->format('Y-m-d'));

        $this->put(route('trips.update', $sameDay), $base + [
            'name' => 'Viagem concluída', 'status' => 'finished',
            'departure_date' => now()->subDays(2)->format('Y-m-d'), 'departure_time' => '10:00',
            'arrival_time' => '14:00',
        ])->assertRedirect(route('trips.index'))->assertSessionHasNoErrors();
        $this->assertSame('finished', $sameDay->fresh()->effectiveStatus());
        $this->assertSame(now()->subDays(2)->format('Y-m-d'), $sameDay->fresh()->departure_at->format('Y-m-d'));
    }
}
