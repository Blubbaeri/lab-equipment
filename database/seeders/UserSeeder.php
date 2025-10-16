<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Ganti dengan password yang aman
            'role' => 'admin',
            'department' => 'Teknik Informatika',
            'nim' => null,
            'face_encoding' => null,
            'email_verified_at' => now(),
        ]);

        // Mahasiswa
        User::create([
            'name' => 'Mahasiswa Satu',
            'email' => 'mahasiswa1@example.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'department' => 'Teknik Elektro',
            'nim' => '220001',
            'face_encoding' => null,
            'email_verified_at' => now(),
        ]);

        // Dosen
        User::create([
            'name' => 'Dosen Pengampu',
            'email' => 'dosen@example.com',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'department' => 'Teknik Mesin',
            'nim' => null,
            'face_encoding' => null,
            'email_verified_at' => now(),
        ]);

        // Staff
        User::create([
            'name' => 'Staff Laboratorium',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'department' => 'Laboratorium Otomotif',
            'nim' => null,
            'face_encoding' => null,
            'email_verified_at' => now(),
        ]);
    }
}