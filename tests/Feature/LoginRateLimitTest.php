<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rate_limit_returns_a_portuguese_message(): void
    {
        $user = User::factory()->create();
        $credentials = ['email' => $user->email, 'password' => 'senha-incorreta'];

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post(route('login.store'), $credentials)->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), $credentials)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('Muitas tentativas de login.', session('errors')->first('email'));
        $this->assertGuest();
    }
}
