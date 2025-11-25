<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        $jurusans = [
            ['id' => 1, 'nama' => 'PPLG (Pengembangan Perangkat Lunak dan Gim)', 'kuota' => 36],
            ['id' => 2, 'nama' => 'Animasi', 'kuota' => 36],
            ['id' => 3, 'nama' => 'Akuntansi', 'kuota' => 36],
            ['id' => 4, 'nama' => 'Pemasaran', 'kuota' => 36],
            ['id' => 5, 'nama' => 'DKV (Desain Komunikasi Visual)', 'kuota' => 36],
        ];
        
        foreach ($jurusans as $jurusan) {
            \App\Models\Jurusan::updateOrCreate(
                ['id' => $jurusan['id']],
                $jurusan
            );
        }
    }
}