<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restoran;

class RestoranSeeder extends Seeder
{
    public function run(): void
    {
        Restoran::insert([
            [
                'nama' => 'Restoran Padang Sederhana',
                'email' => 'padang@example.com',
                'alamat' => 'Jl. Sudirman No. 123, Jakarta',
                'no_telp' => '081234567890'
            ],
            [
                'nama' => 'Warung Ayam Bakar',
                'email' => 'ayam@example.com',
                'alamat' => 'Jl. Malioboro No. 45, Yogyakarta',
                'no_telp' => '082233445566'
            ],
            [
                'nama' => 'Cafe Kopi Kita',
                'email' => 'kopi@example.com',
                'alamat' => 'Jl. Braga No. 10, Bandung',
                'no_telp' => '083344556677'
            ]
        ]);
    }
}
