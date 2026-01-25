<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Sistem',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create Staff Users
        User::firstOrCreate(
            ['email' => 'staff1@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff2@example.com'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );

        // Create Mahasiswa Users
        User::firstOrCreate(
            ['email' => 'mahasiswa1@example.com'],
            [
                'name' => 'Ahmad Hidayat',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'mahasiswa2@example.com'],
            [
                'name' => 'Nur Azizah',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'mahasiswa3@example.com'],
            [
                'name' => 'Rinto Harahap',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        );
    }
}
