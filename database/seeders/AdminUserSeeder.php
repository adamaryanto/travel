<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Satu akun admin dari .env (ADMIN_EMAIL / ADMIN_PASSWORD).
     * Ganti password setelah login pertama.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@valtera.test')],
            [
                'name' => 'Admin ValteraTravel',
                'role' => 'admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
                'email_verified_at' => now(),
            ]
        );
    }
}
