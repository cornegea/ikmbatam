<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin_pusat@gmail.com'], // Cek berdasarkan email
            [
                // Perhatikan: Kita pakai 'username' sesuai gambar kolom no. 2
                'username' => 'admin_pusat', 
                
                // JANGAN ADA BARIS 'name' DI SINI KARENA DI GAMBAR TIDAK ADA KOLOM NAME
                
                'password' => Hash::make('password123'),
                'role'     => 'admin', // Sesuai gambar kolom no. 6
                'email_verified_at' => now(),
            ]
        );
    }
}