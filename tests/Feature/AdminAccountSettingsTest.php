<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_account_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Akun');
    }

    public function test_admin_can_update_name_and_login_email(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'name' => 'Admin Baru',
                'email' => 'admin-baru@example.com',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Admin Baru',
            'email' => 'admin-baru@example.com',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_can_change_password_without_applicant_complexity_rules(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'passwordlama']);

        $this->actingAs($admin)
            ->patch(route('admin.settings.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'password' => 'passwordbaru',
                'password_confirmation' => 'passwordbaru',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertTrue(Hash::check('passwordbaru', $admin->fresh()->password));
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->admin()->create(['email' => 'taken@example.com']);

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->patch(route('admin.settings.update'), [
                'name' => $admin->name,
                'email' => 'taken@example.com',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors('email');
    }

    public function test_applicant_cannot_access_account_settings(): void
    {
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->get(route('admin.settings.edit'))
            ->assertForbidden();
    }
}
