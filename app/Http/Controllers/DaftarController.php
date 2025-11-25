<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DaftarController extends Controller {
    
    public function index() {
        $jurusans = Jurusan::where('status', 'aktif')->get();
        $gelombangs = Gelombang::where('status', 'aktif')->get();
        return view('daftar.form', compact('jurusans', 'gelombangs'));
    }

    public function store(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required|max:150',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|max:20',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|max:20',
            'alamat' => 'required',
            'asal_sekolah' => 'required|max:150',
            'tahun_lulus' => 'required|integer|min:2020|max:2025',
            'nisn' => 'required|max:20|unique:pendaftaran,nisn',
            'jurusan_id' => 'required|exists:jurusans,id',
            'gelombang_id' => 'required|exists:gelombangs,id',
        ]);

        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make(Str::random(8)),
            'role' => 'siswa',
        ]);

        $noPendaftaran = 'PPDB' . date('Y') . strtoupper(Str::random(6));

        Pendaftaran::create([
            'user_id' => $user->id,
            'no_pendaftaran' => $noPendaftaran,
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
            'status' => 'MENUNGGU',
        ]);

        return redirect()->route('daftar.sukses', $noPendaftaran);
    }

    public function sukses($no) {
        $pendaftaran = Pendaftaran::with(['user', 'jurusan'])
            ->where('no_pendaftaran', $no)
            ->first();
        return view('daftar.sukses', compact('pendaftaran'));
    }
}