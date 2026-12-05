<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@geoedubig.test')],
            [
                'name' => 'Admin',
                'username' => 'admin',
                // Ganti lewat .env di server sungguhan (ADMIN_PASSWORD); nilai bawaan hanya untuk lokal/demo.
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin12345!')),
            ]
        );
        $admin->forceFill(['is_admin' => true])->save();
    }
}
