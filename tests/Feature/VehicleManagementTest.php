<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_can_be_created_filtered_and_updated(): void
    {
        $this->actingAs(User::factory()->create());
        $data = [
            'name' => 'Ônibus Executivo', 'plate' => 'ABC1D23',
            'model' => 'Paradiso', 'chassis' => 'Scania', 'vehicle_type' => 'Ônibus Rodoviário',
            'seat_type' => 'Semi-Leito', 'capacity' => 46, 'year' => 2025,
            'amenities_present' => 1, 'amenities' => ['Internet', 'WC'],
        ];
        $this->post(route('vehicles.store'), $data)->assertRedirect(route('vehicles.index'));
        $vehicle = Vehicle::firstOrFail();
        $this->assertSame('201', $vehicle->prefix);
        $this->get(route('vehicles.index', ['q' => '201', 'type' => 'Ônibus Rodoviário']))
            ->assertOk()
            ->assertViewHas('vehicles', fn ($vehicles) => $vehicles->count() === 1);
        unset($data['amenities']);
        $this->put(route('vehicles.update', $vehicle), $data)->assertRedirect(route('vehicles.index'));
        $this->assertSame([], $vehicle->fresh()->amenities);
        $this->delete(route('vehicles.destroy', $vehicle))->assertRedirect(route('vehicles.index'));
        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
        $this->post(route('vehicles.store'), $data)->assertRedirect(route('vehicles.index'));
        $this->assertSame('202', Vehicle::firstOrFail()->prefix);
    }
}
