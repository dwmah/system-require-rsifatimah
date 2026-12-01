<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_is_recognized_as_admin_and_superadmin(): void
    {
        $user = User::factory()->superadmin()->create();

        $this->assertTrue($user->isAdmin());
        $this->assertTrue($user->isSuperadmin());
    }

    public function test_admin_is_not_recognized_as_superadmin(): void
    {
        $user = User::factory()->admin()->create();

        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isSuperadmin());
    }
}
