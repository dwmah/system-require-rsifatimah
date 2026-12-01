<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_login_pages_render_with_their_role_specific_post_routes(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('admin/login');
        $this->get('/superadmin/login')->assertOk()->assertSee('superadmin/login');
    }

    public function test_superadmin_login_page_accepts_only_superadmin(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'email' => 'superadmin@example.com',
            'password' => 'password',
        ]);

        $this->post('/superadmin/login', [
            'email' => $superadmin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_cannot_login_through_superadmin_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->from('/superadmin/login')
            ->post('/superadmin/login', [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect('/superadmin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_login_through_applicant_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->from('/masuk')
            ->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_logout_returns_to_admin_login_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_superadmin_logout_returns_to_superadmin_login_page(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->post(route('logout'))
            ->assertRedirect(route('superadmin.login'));
    }

    public function test_admin_login_is_rate_limited(): void
    {
        foreach (range(1, 6) as $attempt) {
            $response = $this->from('/admin/login')->post(route('admin.login.store'), [
                'email' => 'unknown@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $response->assertTooManyRequests();
    }
}
