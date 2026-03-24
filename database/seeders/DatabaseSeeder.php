<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Baris ini yang paling penting, Pani!
        $this->call([
            UserSeeder::class,
        ]);
    }
}