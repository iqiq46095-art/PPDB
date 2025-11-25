<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MultiStepController extends Controller
{
    public function submitFinal(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        try {
            // Ambil data dari session atau localStorage (simulasi)
            $userData = [
                'nama_lengkap' => $request->session()->get('nama_lengkap', 'Test User'),
                'email' => $request->session()->get('email', 'test@example.com'),
                'nisn' => $request->session()->get('nisn', '1234567890'),
                'no_hp' => $request->session()->get('no_hp', '081234567890'),
                'jenis_kelamin' => $request->session()->get('jenis_kelamin', 'L'),
                'tempat_lahir' => $request->session()->get('tempat_lahir', 'Jakarta'),
                'tanggal_lahir' => $request->session()->get('tanggal_lahir', '2005-01-01'),
                'agama' => $request->session()->get('agama', 'Islam'),
                'alamat' => $request->session()->get('alamat', 'Jakarta'),
                'asal_sekolah' => $request->session()->get('asal_sekolah', 'SMP Test'),
                'tahun_lulus' => $request->session()->get('tahun_lulus', 2023),
                'jurusan_id' => $request->session()->get('jurusan_id', 1),
                'gelombang_id' => $request->session()->get('gelombang_id', 1),
            ];

            // Buat user baru
            $user = User::create([
                'name' => $userData['nama_lengkap'],
                'email' => $userData['email'],
                'password' => Hash::make(Str::random(8)),
                'role' => 'siswa',
            ]);

            // Generate nomor pendaftaran
            $noPendaftaran = 'PPDB' . date('Y') . strtoupper(Str::random(6));

            // Upload bukti transfer
            $buktiPath = null;
            if ($request->hasFile('bukti_transfer')) {
                $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
            }

            // Simpan pendaftaran
            $pendaftaran = Pendaftaran::create([
                'user_id' => $user->id,
                'no_pendaftaran' => $noPendaftaran,
                'nisn' => $userData['nisn'],
                'jenis_kelamin' => $userData['jenis_kelamin'],
                'tempat_lahir' => $userData['tempat_lahir'],
                'tanggal_lahir' => $userData['tanggal_lahir'],
                'agama' => $userData['agama'],
                'alamat' => $userData['alamat'],
                'asal_sekolah' => $userData['asal_sekolah'],
                'tahun_lulus' => $userData['tahun_lulus'],
                'jurusan_id' => $userData['jurusan_id'],
                'gelombang_id' => $userData['gelombang_id'],
                'no_hp' => $userData['no_hp'],
                'bukti_transfer' => $buktiPath,
                'payment_method' => $request->payment_method,
                'status' => 'MENUNGGU',
            ]);

            // Clear session
            $request->session()->flush();

            return redirect()->route('pendaftaran.success', $noPendaftaran);

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}