<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user dummy menggunakan factory (opsional)
        User::factory(5)->create();

        // Tambahkan akun admin default untuk login PPDB
        DB::table('users')->insert([
            'name' => 'Admin PPDB',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Jalankan seeder untuk data gelombang
        $this->call(GelombangSeeder::class);
    }
}
