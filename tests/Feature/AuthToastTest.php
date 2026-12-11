<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthToastTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_admin_login_flash_is_available_to_the_toast(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@example.test',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.index'))
            ->assertSessionHas('success', 'Sign in success');

        $this->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Sign in success');
    }

    public function test_failed_login_validation_error_is_available_to_the_toast(): void
    {
        $this->followingRedirects()
            ->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@example.test',
                'password' => 'wrong-password',
            ])
            ->assertOk()
            ->assertSee('The provided credentials do not match our records.');
    }
}
