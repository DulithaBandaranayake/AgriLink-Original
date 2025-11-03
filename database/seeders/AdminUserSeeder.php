<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'AgriLink Administrator',
            'email' => 'admin@agrilink.lk',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'kyc_status' => 'verified',
            'email_verified_at' => now(),
        ]);
    }
}