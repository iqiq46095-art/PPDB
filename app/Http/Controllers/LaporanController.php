<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Gelombang;
use App\Models\Jurusan;

class LaporanController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
        $gelombangs = Gelombang::all();
        $jurusans = Jurusan::all();
        
        $userRole = session('user_role');
        
        if ($userRole === 'kepsek') {
            return view('laporan.kepsek', compact('pendaftarans', 'gelombangs', 'jurusans'));
        }
        
        return view('laporan.index', compact('pendaftarans', 'gelombangs', 'jurusans'));
    }
}