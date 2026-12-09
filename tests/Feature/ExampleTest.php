<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_to_role_dashboard(): void
    {
        $dashboards = [
            'admin' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'pelanggan' => 'pelanggan.dashboard',
        ];

        foreach ($dashboards as $role => $routeName) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get('/')
                ->assertRedirect(route($routeName));
        }
    }
}
