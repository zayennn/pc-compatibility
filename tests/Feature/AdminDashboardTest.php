<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_can_open_the_admin_dashboard(): void
    {
        $admin = User::factory()->make(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Admin overview');
    }

    public function test_regular_user_cannot_open_the_admin_dashboard(): void
    {
        $user = User::factory()->make(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.index'))
            ->assertForbidden();
    }
}
