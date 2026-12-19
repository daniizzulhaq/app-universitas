<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@kampus.test');

        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        User::create([
            'name' => 'Administrator',
            'email' => $email,
            'password' => env('ADMIN_PASSWORD', 'Admin12345'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->command?->warn("Akun admin dibuat: {$email} — segera ganti kata sandinya setelah login.");
    }
}
