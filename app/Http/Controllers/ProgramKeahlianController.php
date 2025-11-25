<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Jurusan;

class ProgramKeahlianController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::orderBy('id')->get();
        $pendaftarans = Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
        
        return view('program-keahlian.index', compact('jurusans', 'pendaftarans'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|integer|min:1'
        ]);
        
        $jurusan = Jurusan::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'kuota' => $request->kuota
        ]);
        
        return redirect()->route('program-keahlian.index')
                        ->with('success', 'Jurusan "' . $jurusan->nama . '" berhasil ditambahkan!');
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|integer|min:1'
        ]);
        
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'kuota' => $request->kuota
        ]);
        
        return redirect()->route('program-keahlian.index')
                        ->with('success', 'Jurusan "' . $jurusan->nama . '" berhasil diperbarui!');
    }
    
    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $namaJurusan = $jurusan->nama;
        
        // Cek apakah ada pendaftaran yang menggunakan jurusan ini
        $pendaftaranCount = Pendaftaran::where('jurusan_id', $id)->count();
        
        if ($pendaftaranCount > 0) {
            return redirect()->route('program-keahlian.index')
                            ->with('error', "Tidak dapat menghapus jurusan {$namaJurusan} karena masih ada {$pendaftaranCount} siswa yang terdaftar di jurusan ini.");
        }
        
        $jurusan->delete();
        
        return redirect()->route('program-keahlian.index')
                        ->with('success', 'Jurusan "' . $namaJurusan . '" berhasil dihapus!');
    }
    
    public function transferAndDelete(Request $request, $id)
    {
        $request->validate([
            'target_jurusan_id' => 'required|exists:jurusans,id|different:' . $id
        ]);
        
        $jurusan = Jurusan::findOrFail($id);
        $targetJurusan = Jurusan::findOrFail($request->target_jurusan_id);
        
        // Transfer semua siswa ke jurusan tujuan
        $transferCount = Pendaftaran::where('jurusan_id', $id)
                                   ->update(['jurusan_id' => $request->target_jurusan_id]);
        
        // Hapus jurusan setelah transfer
        $jurusan->delete();
        
        return redirect()->route('program-keahlian.index')
                        ->with('success', "Berhasil memindahkan {$transferCount} siswa dari jurusan {$jurusan->nama} ke {$targetJurusan->nama} dan menghapus jurusan tersebut.");
    }
}