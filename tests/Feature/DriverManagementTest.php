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
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $data = [
            'name' => 'Carlos Teste', 'email' => 'carlos@example.test',
            'cpf' => '123.456.789-01', 'cnh_number' => '12345678900',
            'cnh_category' => 'D', 'cnh_expires_at' => now()->addYear()->format('Y-m-d'),
            'registration_number' => 'MAT-123', 'city' => 'Pelotas', 'state' => 'RS',
            'birth_date' => '1990-01-01', 'rg' => '12345678902',
            'address' => 'Rua de Teste', 'address_number' => '10',
            'postal_code' => '96000000', 'phone' => '53999999999',
            'address_complement' => 'Apartamento 101', 'reference_point' => 'Ao lado da academia Atlas',
        ];
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/aXcAAAAASUVORK5CYII=');
        $this->post(route('drivers.store'), [...$data, 'photo' => UploadedFile::fake()->createWithContent('foto.png', $png)])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('drivers.index'));
        $driver = Driver::where('cpf', '12345678901')->firstOrFail();

        $this->get(route('drivers.index', ['q' => 'MAT-123', 'category' => 'D']))
            ->assertOk()
            ->assertViewHas('drivers', fn ($drivers) => $drivers->count() === 1 && $drivers->first()->id === $driver->id);

        $this->put(route('drivers.update', $driver), [...$data, 'city' => 'Rio Grande'])
            ->assertRedirect(route('drivers.index'));
        $this->assertSame('Rio Grande', $driver->fresh()->city);
        $this->put(route('drivers.update', $driver), [...$data, 'rg' => '01.234.567-X'])
            ->assertSessionHasNoErrors();
        $this->assertSame('01.234.567-X', $driver->fresh()->rg);
        $this->put(route('drivers.update', $driver), [...$data, 'rg' => '123.456.789-01'])
            ->assertSessionHasNoErrors();
        $this->assertSame('123.456.789-01', $driver->fresh()->rg);
        $this->put(route('drivers.update', $driver), [...$data, 'rg' => '123456789012'])
            ->assertSessionHasNoErrors();
        $this->assertSame('123456789012', $driver->fresh()->rg);
        $this->put(route('drivers.update', $driver), [...$data, 'rg' => null])
            ->assertSessionHasNoErrors();
        $this->assertNull($driver->fresh()->rg);
        $this->delete(route('drivers.destroy', $driver))->assertRedirect(route('drivers.index'));
        $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);
    }

    public function test_driver_requires_complete_data_and_exact_document_lengths(): void
    {
        $this->actingAs(User::factory()->create());
        $this->postJson(route('drivers.store'), [
            'cpf' => '123456789012',
            'rg' => '123456789012',
            'cnh_number' => '123456789012',
            'postal_code' => '123456789',
        ])->assertUnprocessable()->assertJsonValidationErrors([
            'name', 'cpf', 'cnh_number', 'postal_code', 'birth_date',
            'registration_number', 'address', 'address_number', 'city', 'state',
            'photo', 'phone', 'email', 'cnh_category', 'cnh_expires_at',
            'address_complement',
        ]);
        $this->assertDatabaseCount('drivers', 0);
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
