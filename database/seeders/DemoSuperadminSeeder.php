<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSuperadminSeeder extends Seeder
{
    public function run(): void
    {
        if (config('app.env') !== 'local') {
            return;
        }

        $email = config('app.demo_superadmin.email');
        $password = config('app.demo_superadmin.password');

        if (! is_string($email) || $email === '' || ! is_string($password) || mb_strlen($password) < 8) {
            $this->command?->warn('Demo superadmin dilewati. Isi DEMO_SUPERADMIN_EMAIL dan DEMO_SUPERADMIN_PASSWORD untuk mengaktifkannya.');

            return;
        }

        User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => config('app.demo_superadmin.name'),
                'role' => User::ROLE_SUPERADMIN,
                'password' => Hash::make($password),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
