<?php

namespace TestsFeature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_block_and_unblock_another_user(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)->patch(route('users.block', $user))
            ->assertRedirect(route('users.index'));
        $this->assertTrue($user->fresh()->is_blocked);

        $this->patch(route('users.unblock', $user))
            ->assertRedirect(route('users.index'));
        $this->assertFalse($user->fresh()->is_blocked);
    }

    public function test_admin_cannot_block_their_own_account(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->patch(route('users.block', $admin))
            ->assertSessionHasErrors('user');
        $this->assertFalse($admin->fresh()->is_blocked);
    }

    public function test_admin_can_update_password_without_confirmation(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'nova-senha-segura',
        ])->assertRedirect(route('users.index'))->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('nova-senha-segura', $user->fresh()->password));
        $this->assertTrue($user->fresh()->must_change_password);
    }

    public function test_new_user_password_mismatch_is_reported_in_portuguese(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Novo administrador',
            'email' => 'novo@example.test',
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-diferente',
        ])->assertSessionHasErrors([
            'password' => 'A confirmação de senha não coincide com a senha informada.',
        ]);
    }

    public function test_admin_can_keep_password_when_editing(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Nome atualizado',
            'email' => $user->email,
        ])->assertRedirect(route('users.index'))->assertSessionHasNoErrors();

        $this->assertSame($originalPassword, $user->fresh()->password);
    }

    public function test_blocked_user_cannot_log_in_or_keep_a_session(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_blocked' => true, 'password' => Hash::make('test-password')])->save();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'test-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_search_and_sort(): void
    {
        $admin = User::factory()->create(['name' => 'Administrador']);
        User::factory()->create(['name' => 'Maria Exemplo']);
        User::factory()->create(['name' => 'Outra Pessoa']);

        $this->actingAs($admin)->get(route('users.index', ['q' => 'Maria', 'sort' => 'name_desc']))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->count() === 1 && $users->first()->name === 'Maria Exemplo');
    }
}
