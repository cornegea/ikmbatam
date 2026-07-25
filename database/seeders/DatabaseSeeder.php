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
        // Memanggil file AdminSeeder khusus yang sudah Anda buat
        $this->call([
            AdminSeeder::class,
        ]);
    }
}