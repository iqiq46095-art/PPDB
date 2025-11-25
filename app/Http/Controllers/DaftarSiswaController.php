<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\Gelombang;

class DaftarSiswaController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Perbaiki data siswa yang jurusan_id-nya tidak valid
            $this->fixInvalidJurusan();
            
            $query = Pendaftaran::with(['user', 'jurusan', 'gelombang']);
            
            // Filter berdasarkan status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            // Filter berdasarkan jurusan
            if ($request->filled('jurusan_id')) {
                $query->where('jurusan_id', $request->jurusan_id);
            }
            
            // Filter berdasarkan gelombang
            if ($request->filled('gelombang_id')) {
                $query->where('gelombang_id', $request->gelombang_id);
            }
            
            // Search berdasarkan nama atau NISN
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->whereHas('user', function($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })->orWhere('nisn', 'like', "%{$search}%")
                      ->orWhere('no_pendaftaran', 'like', "%{$search}%");
                });
            }
            
            $pendaftarans = $query->orderBy('created_at', 'desc')->paginate(20);
            $jurusans = Jurusan::orderBy('id')->get();
            $gelombangs = Gelombang::all();
            
            $userRole = session('user_role');
            
            if ($userRole === 'kepsek') {
                return view('daftar-siswa.kepsek', compact('pendaftarans', 'jurusans', 'gelombangs'));
            } elseif ($userRole === 'panitia') {
                return view('daftar-siswa.panitia', compact('pendaftarans', 'jurusans', 'gelombangs'));
            }
            
            return view('daftar-siswa.index', compact('pendaftarans', 'jurusans', 'gelombangs'));
        } catch (\Exception $e) {
            // Fallback ke view sederhana
            $pendaftarans = Pendaftaran::with('user')->get();
            return view('daftar-siswa.index-simple', compact('pendaftarans'));
        }
    }
    
    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'jurusan', 'gelombang'])->findOrFail($id);
        return view('daftar-siswa.show', compact('pendaftaran'));
    }
    
    public function edit($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'jurusan', 'gelombang'])->findOrFail($id);
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        return view('daftar-siswa.edit', compact('pendaftaran', 'jurusans', 'gelombangs'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nisn' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:20',
            'alamat' => 'required|string',
            'asal_sekolah' => 'required|string|max:150',
            'tahun_lulus' => 'required|integer|min:2020|max:2025',
            'jurusan_id' => 'required|exists:jurusans,id',
            'gelombang_id' => 'required|exists:gelombangs,id',
            'no_hp' => 'required|string|max:20'
        ]);
        
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Update user data
        $pendaftaran->user->update([
            'name' => $request->nama_lengkap
        ]);
        
        // Update pendaftaran data
        $pendaftaran->update([
            'nisn' => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'asal_sekolah' => $request->asal_sekolah,
            'tahun_lulus' => $request->tahun_lulus,
            'jurusan_id' => $request->jurusan_id,
            'gelombang_id' => $request->gelombang_id,
            'no_hp' => $request->no_hp
        ]);
        
        return redirect()->route('daftar-siswa.index')->with('success', 'Data siswa berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $user = $pendaftaran->user;
        
        // Delete pendaftaran first
        $pendaftaran->delete();
        
        // Delete user
        $user->delete();
        
        return redirect()->route('daftar-siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:MENUNGGU,TERVERIFIKASI,DITERIMA,DITOLAK'
        ]);
        
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status berhasil diperbarui');
    }
    
    private function fixInvalidJurusan()
    {
        // Ambil semua jurusan yang tersedia
        $jurusans = Jurusan::all();
        
        if ($jurusans->count() > 0) {
            $firstJurusan = $jurusans->first();
            
            // Perbaiki pendaftaran yang jurusan_id-nya null atau tidak valid
            Pendaftaran::whereNull('jurusan_id')
                ->orWhereNotIn('jurusan_id', $jurusans->pluck('id'))
                ->update(['jurusan_id' => $firstJurusan->id]);
        }
    }
}