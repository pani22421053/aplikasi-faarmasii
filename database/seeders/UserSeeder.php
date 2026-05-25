<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Resmi Pemilik untuk Skripsi
        User::create([
            'name' => 'Stephany Pemilik',
            'username' => 'pemilik',
            'password' => Hash::make('123456'),
            'role' => 'pemilik',
        ]);

        // Akun Resmi Kasir untuk Skripsi
        User::create([
            'name' => 'Staff Kasir',
            'username' => 'kasir',
            'password' => Hash::make('123456'),
            'role' => 'kasir',
        ]);
    }
}