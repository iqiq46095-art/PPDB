<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\Gelombang;
use Illuminate\Support\Facades\Hash;

class PendaftaranSeeder extends Seeder
{
    public function run()
    {
        // Pastikan ada jurusan dan gelombang
        $jurusan = Jurusan::first();
        $gelombang = Gelombang::first();
        
        if (!$jurusan || !$gelombang) {
            $this->command->info('Jalankan JurusanSeeder dan GelombangSeeder terlebih dahulu');
            return;
        }

        // Buat user dummy
        $users = [
            [
                'name' => 'Ahmad Rizki Pratama',
                'email' => 'ahmad.rizki@example.com',
                'password' => Hash::make('password'),
                'role' => 'siswa'
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com', 
                'password' => Hash::make('password'),
                'role' => 'siswa'
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'password' => Hash::make('password'),
                'role' => 'siswa'
            ]
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);
            
            // Buat pendaftaran
            Pendaftaran::create([
                'user_id' => $user->id,
                'no_pendaftaran' => 'PPDB' . date('Y') . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                'nisn' => '00' . rand(10000000, 99999999),
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2007-' . rand(1, 12) . '-' . rand(1, 28),
                'agama' => 'Islam',
                'alamat' => 'Jl. Contoh No. ' . rand(1, 100) . ', Jakarta',
                'asal_sekolah' => 'SMP Negeri ' . rand(1, 50),
                'tahun_lulus' => 2024,
                'jurusan_id' => $jurusan->id,
                'gelombang_id' => $gelombang->id,
                'no_hp' => '08' . rand(1000000000, 9999999999),
                'pas_foto' => 'berkas-persyaratan/dummy-pas-foto.jpg',
                'ijazah' => 'berkas-persyaratan/dummy-ijazah.pdf',
                'kartu_keluarga' => 'berkas-persyaratan/dummy-kk.pdf',
                'akte_kelahiran' => 'berkas-persyaratan/dummy-akte.pdf',
                'bukti_transfer' => 'bukti-pembayaran/dummy-transfer.jpg',
                'payment_method' => 'Transfer Bank',
                'status' => ['MENUNGGU', 'TERVERIFIKASI', 'DITERIMA'][rand(0, 2)]
            ]);
        }
        
        $this->command->info('Data dummy pendaftaran berhasil dibuat');
    }
}