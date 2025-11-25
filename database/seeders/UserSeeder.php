<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Panitia
        User::create([
            'name' => 'Panitia PPDB',
            'email' => 'panitia@gmail.com',
            'password' => Hash::make('panitia123'),
            'role' => 'panitia'
        ]);

        // Kepala Sekolah
        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@gmail.com',
            'password' => Hash::make('kepsek123'),
            'role' => 'kepsek'
        ]);
    }
}