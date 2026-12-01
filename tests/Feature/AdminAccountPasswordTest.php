<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_update_admin_password_without_complexity_rules(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($superadmin)
            ->patch(route('admin.admins.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'is_active' => 1,
                'password' => 'passwordbaru',
                'password_confirmation' => 'passwordbaru',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $this->assertTrue(Hash::check('passwordbaru', $admin->fresh()->password));
    }

    public function test_admin_reset_password_does_not_require_applicant_complexity_rules(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('password.update'), [
            'email' => $admin->email,
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
            'token' => 'invalid-token',
        ])->assertSessionDoesntHaveErrors('password');
    }
}
