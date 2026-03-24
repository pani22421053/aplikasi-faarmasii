<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Penting untuk memanggil Model User
use Illuminate\Support\Facades\Hash; // Penting untuk enkripsi password

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat data untuk PEMILIK
        User::create([
            'name' => 'Pani Pemilik',
            'username' => 'pemilik',
            'password' => Hash::make('password123'), // Passwordnya nanti: password123
            'role' => 'pemilik',
        ]);

        // 2. Buat data untuk KASIR
        User::create([
            'name' => 'Staff Kasir',
            'username' => 'kasir',
            'password' => Hash::make('password123'), // Passwordnya nanti: password123
            'role' => 'kasir',
        ]);
    }
}