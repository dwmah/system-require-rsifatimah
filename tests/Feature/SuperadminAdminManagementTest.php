<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SuperadminAdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_create_admin(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->post(route('admin.admins.store'), [
                'name' => 'Admin Baru',
                'email' => 'admin-baru@example.com',
                'password' => 'passwordbaru',
                'password_confirmation' => 'passwordbaru',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'admin-baru@example.com',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_cannot_access_admin_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.admins.index'))
            ->assertForbidden();
    }

    public function test_superadmin_can_soft_delete_and_restore_admin(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($superadmin)
            ->delete(route('admin.admins.destroy', $admin))
            ->assertRedirect(route('admin.admins.index'));

        $this->assertSoftDeleted('users', ['id' => $admin->id]);

        $this->actingAs($superadmin)
            ->post(route('admin.admins.restore', $admin->id))
            ->assertRedirect(route('admin.admins.index'));

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'deleted_at' => null]);
    }

    public function test_superadmin_can_permanently_delete_soft_deleted_admin(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $admin = User::factory()->admin()->create();
        $admin->delete();

        $this->actingAs($superadmin)
            ->delete(route('admin.admins.force-delete', $admin->id), [
                'email_confirmation' => $admin->email,
            ])
            ->assertRedirect(route('admin.admins.index'));

        $this->assertDatabaseMissing('users', ['id' => $admin->id]);
    }

    public function test_permanent_delete_removes_sessions_and_password_reset_tokens(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $admin = User::factory()->admin()->create();
        $admin->delete();

        DB::table('sessions')->insert([
            'id' => 'admin-session',
            'user_id' => $admin->id,
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);
        DB::table('password_reset_tokens')->insert([
            'email' => $admin->email,
            'token' => 'token',
            'created_at' => now(),
        ]);

        $this->actingAs($superadmin)->delete(route('admin.admins.force-delete', $admin->id), [
            'email_confirmation' => $admin->email,
        ]);

        $this->assertDatabaseMissing('sessions', ['user_id' => $admin->id]);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $admin->email]);
    }
}
