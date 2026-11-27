<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_pengurus_credentials_sign_in(): void
    {
        $user = User::factory()->create([
            'email' => 'pengurus@example.test',
            'password' => 'secret-password',
            'role' => 'pengurus',
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected_and_shown_in_login_modal(): void
    {
        $this->followingRedirects()->from(route('home'))->post(route('login'), [
            'email' => 'unknown@example.test',
            'password' => 'wrong-password',
        ])->assertOk()
          ->assertSee('Email atau kata sandi salah.')
          ->assertSee('role="dialog"', false);

        $this->assertGuest();
    }
}