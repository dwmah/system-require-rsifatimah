<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSuperadminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSuperadminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_superadmin_seeder_does_not_run_outside_local_environment(): void
    {
        config()->set('app.env', 'testing');
        config()->set('app.demo_superadmin.email', 'demo@example.com');
        config()->set('app.demo_superadmin.password', 'password123');

        $this->seed(DemoSuperadminSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => 'demo@example.com']);
    }

    public function test_demo_superadmin_seeder_creates_configured_local_account(): void
    {
        config()->set('app.env', 'local');
        config()->set('app.demo_superadmin.name', 'Demo Superadmin');
        config()->set('app.demo_superadmin.email', 'demo@example.com');
        config()->set('app.demo_superadmin.password', 'password123');

        $this->seed(DemoSuperadminSeeder::class);

        $this->assertDatabaseHas('users', [
            'name' => 'Demo Superadmin',
            'email' => 'demo@example.com',
            'role' => User::ROLE_SUPERADMIN,
            'is_active' => true,
        ]);
    }
}
