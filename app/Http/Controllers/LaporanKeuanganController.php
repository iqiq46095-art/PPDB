<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Gelombang;
use App\Models\Jurusan;

class LaporanKeuanganController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
        $gelombangs = Gelombang::all();
        $jurusans = Jurusan::all();
        
        // Data keuangan
        $totalPendaftar = $pendaftarans->count();
        $sudahBayar = $pendaftarans->where('bukti_transfer', '!=', null)->count();
        $terverifikasi = $pendaftarans->where('payment_verified', true)->count();
        
        // Hitung total pemasukan berdasarkan harga gelombang untuk yang terverifikasi
        $totalPemasukan = 0;
        foreach($pendaftarans->where('payment_verified', true) as $pendaftaran) {
            $gelombang = $gelombangs->find($pendaftaran->gelombang_id);
            $totalPemasukan += $gelombang ? $gelombang->harga : 100000;
        }
        
        // Cek role user untuk menentukan view yang akan ditampilkan
        $userRole = session('user_role');
        
        if ($userRole == 'keuangan') {
            return view('laporan.keuangan', compact('pendaftarans', 'gelombangs', 'jurusans', 'totalPendaftar', 'sudahBayar', 'terverifikasi', 'totalPemasukan'));
        } elseif ($userRole == 'kepsek') {
            return view('laporan.keuangan-kepsek', compact('pendaftarans', 'gelombangs', 'jurusans', 'totalPendaftar', 'sudahBayar', 'terverifikasi', 'totalPemasukan'));
        } else {
            // Untuk admin
            return view('laporan.keuangan-admin', compact('pendaftarans', 'gelombangs', 'jurusans', 'totalPendaftar', 'sudahBayar', 'terverifikasi', 'totalPemasukan'));
        }
    }
}