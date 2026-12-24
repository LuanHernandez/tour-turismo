<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DriverManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_driver_profile_can_be_created_searched_and_edited(): void
    {
        $this->actingAs(User::factory()->create());
        $data = [
            'name' => 'Carlos Teste', 'email' => 'carlos@example.test',
            'cpf' => '12345678901', 'cnh_number' => '12345678900',
            'cnh_category' => 'D', 'cnh_expires_at' => now()->addYear()->format('Y-m-d'),
            'registration_number' => 'MAT-123', 'city' => 'Pelotas', 'state' => 'RS',
        ];
        $this->post(route('drivers.store'), $data)->assertRedirect(route('drivers.index'));
        $driver = Driver::where('cpf', $data['cpf'])->firstOrFail();

        $this->get(route('drivers.index', ['q' => 'MAT-123', 'category' => 'D']))
            ->assertOk()
            ->assertViewHas('drivers', fn ($drivers) => $drivers->count() === 1 && $drivers->first()->id === $driver->id);

        $this->put(route('drivers.update', $driver), [...$data, 'city' => 'Rio Grande'])
            ->assertRedirect(route('drivers.index'));
        $this->assertSame('Rio Grande', $driver->fresh()->city);
        $this->delete(route('drivers.destroy', $driver))->assertRedirect(route('drivers.index'));
        $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);
    }

    public function test_driver_photo_is_private_and_can_be_updated(): void
    {
        Storage::fake('local');
        $driver = Driver::create([
            'name' => 'Motorista Foto', 'cpf' => '11111111111', 'cnh_number' => '11111111111',
            'cnh_category' => 'D', 'cnh_expires_at' => now()->addYear(),
        ]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/aXcAAAAASUVORK5CYII=');
        $this->actingAs(User::factory()->create())
            ->patch(route('drivers.photo.update', $driver), ['photo' => UploadedFile::fake()->createWithContent('foto.png', $png)])
            ->assertRedirect(route('drivers.index'));
        Storage::disk('local')->assertExists($driver->fresh()->photo_path);
        $this->get(route('drivers.photo', $driver))->assertOk();
        auth()->logout();
        $this->get(route('drivers.photo', $driver))->assertRedirect(route('login'));
    }
}
