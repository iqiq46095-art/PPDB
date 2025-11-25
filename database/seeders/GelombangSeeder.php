<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gelombang;

class GelombangSeeder extends Seeder
{
    public function run()
    {
        Gelombang::create([
            'nama' => 'Gelombang 1',
            'tanggal_mulai' => '2024-01-01',
            'tanggal_selesai' => '2024-03-31',
            'status' => 'aktif',
            'harga' => 150000
        ]);

        Gelombang::create([
            'nama' => 'Gelombang 2', 
            'tanggal_mulai' => '2024-04-01',
            'tanggal_selesai' => '2024-06-30',
            'status' => 'nonaktif',
            'harga' => 200000
        ]);

        Gelombang::create([
            'nama' => 'Gelombang 3',
            'tanggal_mulai' => '2024-07-01', 
            'tanggal_selesai' => '2024-09-30',
            'status' => 'nonaktif',
            'harga' => 250000
        ]);
    }
}