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