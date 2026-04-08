<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada agar tidak duplikat
        if (!User::where('email', 'support@rumahit.com')->exists()) {
            User::create([
                'name' => 'Admin Rumah IT',
                'email' => 'support@rumahit.com',
                'username' => 'admin_pusat',
                'role' => 'admin', // Role khusus ADMIN
                'password' => Hash::make('rumahitadmin99'), // Password Rahasia
                'points' => 99999, 
                'rank_name' => 'Master Admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}