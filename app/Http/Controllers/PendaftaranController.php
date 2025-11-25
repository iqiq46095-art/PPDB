<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PendaftaranController extends Controller {
    
    // TAMPILKAN LANDING PAGE
    public function landing() {
        $jurusans = Jurusan::all();
        $gelombangAktif = Gelombang::first();
        return view('landing', compact('jurusans', 'gelombangAktif'));
    }

    // TAMPILKAN FORM PENDAFTARAN
    public function create() {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        return view('pendaftaran.create', compact('jurusans', 'gelombangs'));
    }

    // SIMPAN DATA PENDAFTARAN
    public function store(Request $request) {
        $validation = [
            'nama_lengkap' => 'required|string|max:150',
            'no_hp' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:20',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'alamat_detail' => 'nullable|string',
            'asal_sekolah' => 'required|string|max:150',
            'tahun_lulus' => 'required|integer|min:2020|max:2025',
            'nisn' => 'required|string|max:20|unique:pendaftaran,nisn',
            'jurusan_id' => 'required|exists:jurusans,id',
            'gelombang_id' => 'required|exists:gelombangs,id',
        ];
        
        // Add email validation only if provided
        if ($request->has('email')) {
            $validation['email'] = 'required|email|unique:users,email';
        }
        
        // Add file validation if files are uploaded
        if ($request->hasFile('pas_foto')) {
            $validation['pas_foto'] = 'required|image|max:2048';
        }
        if ($request->hasFile('ijazah')) {
            $validation['ijazah'] = 'required|file|max:5120';
        }
        if ($request->hasFile('kartu_keluarga')) {
            $validation['kartu_keluarga'] = 'required|file|max:5120';
        }
        if ($request->hasFile('akte_kelahiran')) {
            $validation['akte_kelahiran'] = 'required|file|max:5120';
        }
        if ($request->hasFile('bukti_transfer')) {
            $validation['bukti_transfer'] = 'required|file|max:5120';
        }
        
        $request->validate($validation);

        try {
            // BUAT USER BARU atau gunakan yang sudah login
            if (Auth::check()) {
                $user = Auth::user();
            } else {
                $email = $request->email ?? $request->nama_lengkap . '@temp.com';
                $user = User::create([
                    'name' => $request->nama_lengkap,
                    'email' => $email,
                    'password' => Hash::make(Str::random(8)),
                    'role' => 'siswa',
                ]);
            }

            // GENERATE NOMOR PENDAFTARAN
            $noPendaftaran = 'PPDB' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Handle file uploads
            $filePaths = [];
            $fileFields = ['pas_foto', 'ijazah', 'kartu_keluarga', 'akte_kelahiran', 'bukti_transfer'];
            
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $folder = in_array($field, ['bukti_transfer']) ? 'bukti-pembayaran' : 'berkas-persyaratan';
                    $filePaths[$field] = $request->file($field)->store($folder, 'public');
                }
            }

            // SIMPAN PENDAFTARAN
            $pendaftaranData = [
                'user_id' => $user->id,
                'no_pendaftaran' => $noPendaftaran,
                'nisn' => $request->nisn,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'agama' => $request->agama,
                'alamat' => $request->alamat,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'alamat_detail' => $request->alamat_detail,
                'asal_sekolah' => $request->asal_sekolah,
                'tahun_lulus' => $request->tahun_lulus,
                'jurusan_id' => $request->jurusan_id,
                'gelombang_id' => $request->gelombang_id,
                'no_hp' => $request->no_hp,
                'payment_method' => $request->payment_method,
                'status' => 'MENUNGGU',
            ];
            
            // Add file paths to data
            $pendaftaranData = array_merge($pendaftaranData, $filePaths);
            
            Pendaftaran::create($pendaftaranData);

            return redirect()->route('pendaftaran.success', $noPendaftaran);

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // TAMPILKAN HALAMAN SUKSES
    public function success($no) {
        $pendaftaran = Pendaftaran::with(['user', 'jurusan'])
            ->where('no_pendaftaran', $no)
            ->first();
        return view('pendaftaran.success', compact('pendaftaran'));
    }

    // TAMPILKAN FORM MULTI-STEP
    public function multiStep() {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        return view('pendaftaran.multi-step', compact('jurusans', 'gelombangs'));
    }

    // TAMPILKAN FORM DAFTAR BARU
    public function daftarBaru() {
        $jurusans = Jurusan::all();
        $gelombangs = Gelombang::all();
        $gelombangAktif = Gelombang::where('status', 'aktif')->first();
        return view('pendaftaran.daftar-baru', compact('jurusans', 'gelombangs', 'gelombangAktif'));
    }

    // SUBMIT FORM DAFTAR BARU
    public function submit(Request $request) {
        return $this->store($request);
    }

    // DASHBOARD ADMIN
    public function index() {
        $pendaftarans = Pendaftaran::with(['user'])->get();
        return view('admin', compact('pendaftarans'));
    }
}