<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaftarSiswaController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\GelombangController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\ProgramKeahlianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanKeuanganController;

// Landing Page (Halaman Utama)
Route::get('/', [PendaftaranController::class, 'landing'])->name('landing');

// Menu Pendaftaran Siswa
Route::get('/daftar', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::get('/daftar-3-tahap', [PendaftaranController::class, 'multiStep'])->name('pendaftaran.multi-step');
Route::post('/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/daftar/success/{no}', [PendaftaranController::class, 'success'])->name('pendaftaran.success');

// Route pendaftaran baru (sederhana)
Route::get('/pendaftaran/daftar', function() {
    $gelombangAktif = \App\Models\Gelombang::aktif()->first();
    $gelombangs = \App\Models\Gelombang::all();
    $jurusans = \App\Models\Jurusan::all();
    return view('pendaftaran.daftar-baru', compact('gelombangAktif', 'gelombangs', 'jurusans')); 
})->name('pendaftaran.daftar');

Route::post('/pendaftaran/submit', function(Request $request) {
    $validation = [
        'nama_lengkap' => 'required|string|max:150',
        'email' => 'required|email|unique:users,email',
        'nisn' => 'required|string|max:20|unique:pendaftaran,nisn',
        'no_hp' => 'required|string|max:20',
        'jenis_kelamin' => 'required|in:L,P',
        'agama' => 'required|string',
        'tempat_lahir' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required|string',
        'asal_sekolah' => 'required|string',
        'tahun_lulus' => 'required|integer|min:2020|max:2025',
        'jurusan_id' => 'required|exists:jurusans,id',
        'gelombang_id' => 'required|exists:gelombangs,id',
        'nama_ayah' => 'required|string|max:150',
        'pekerjaan_ayah' => 'required|string|max:100',
        'nama_ibu' => 'required|string|max:150',
        'pekerjaan_ibu' => 'required|string|max:100',
        'no_hp_ortu' => 'required|string|max:20',
        'alamat_ortu' => 'nullable|string',
        'nama_pengirim' => 'required|string|max:150',
        'jumlah_transfer' => 'required|integer',
        'tanggal_transfer' => 'required|date',
        'bank_pengirim' => 'required|string',
        'catatan_pembayaran' => 'nullable|string'
    ];
    
    // Add file validation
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
        $validation['bukti_transfer'] = 'required|file|max:2048';
    }

    
    $request->validate($validation);
    
    try {
        // Buat user baru
        $user = \App\Models\User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(8)),
            'role' => 'siswa'
        ]);

        // Generate nomor pendaftaran
        $noPendaftaran = 'PPDB' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        // Handle file uploads
        $filePaths = [];
        $fileFields = ['pas_foto', 'ijazah', 'kartu_keluarga', 'akte_kelahiran', 'bukti_transfer'];
        
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $filePaths[$field] = $request->file($field)->store('berkas-persyaratan', 'public');
            }
        }

        // Simpan pendaftaran
        $pendaftaranData = [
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
            'no_hp' => $request->no_hp,
            'nama_ayah' => $request->nama_ayah,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'no_hp_ortu' => $request->no_hp_ortu,
            'alamat_ortu' => $request->alamat_ortu,
            'nama_pengirim' => $request->nama_pengirim,
            'jumlah_transfer' => $request->jumlah_transfer,
            'tanggal_transfer' => $request->tanggal_transfer,
            'bank_pengirim' => $request->bank_pengirim,
            'catatan_pembayaran' => $request->catatan_pembayaran,
            'status' => 'MENUNGGU',
        ];
        
        // Add file paths to data
        $pendaftaranData = array_merge($pendaftaranData, $filePaths);
        
        \App\Models\Pendaftaran::create($pendaftaranData);

        return redirect()->route('pendaftaran.success', $noPendaftaran);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
})->name('pendaftaran.submit');

// API untuk validasi (AJAX)
Route::post('/daftar/check-email', [PendaftaranController::class, 'checkEmail'])->name('pendaftaran.check-email');
Route::post('/daftar/check-nisn', [PendaftaranController::class, 'checkNisn'])->name('pendaftaran.check-nisn');

// Route untuk refresh CSRF token
Route::get('/csrf-token', function() {
    return response()->json(['csrf_token' => csrf_token()]);
});


// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes - hanya untuk admin
Route::middleware(['check.role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        try {
            $pendaftarans = \App\Models\Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
            $jurusans = \App\Models\Jurusan::orderBy('id')->get();
            return view('dashboard', compact('pendaftarans', 'jurusans'));
        } catch (\Exception $e) {
            return response('Error: ' . $e->getMessage(), 500);
        }
    })->name('dashboard');
});

Route::get('/dashboard-panitia', function () {
    try {
        $pendaftarans = \App\Models\Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
        $jurusans = \App\Models\Jurusan::orderBy('id')->get();
        $gelombangs = \App\Models\Gelombang::all();
        return view('dashboard-panitia', compact('pendaftarans', 'jurusans', 'gelombangs'));
    } catch (\Exception $e) {
        return response('Error: ' . $e->getMessage(), 500);
    }
})->name('dashboard.panitia');

Route::get('/dashboard-kepsek', function () {
    $pendaftarans = \App\Models\Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
    $jurusans = \App\Models\Jurusan::all();
    $gelombangs = \App\Models\Gelombang::all();
    return view('dashboard-kepsek', compact('pendaftarans', 'jurusans', 'gelombangs'));
})->middleware('check.role:kepsek')->name('dashboard.kepsek');

Route::get('/dashboard-keuangan', function () {
    $pendaftarans = \App\Models\Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
    $gelombangs = \App\Models\Gelombang::all();
    $jurusans = \App\Models\Jurusan::all();
    
    // Hitung total pemasukan berdasarkan harga gelombang untuk yang terverifikasi
    $totalPemasukan = 0;
    $pemasukanPerJurusan = [];
    
    foreach($jurusans as $jurusan) {
        $pemasukanPerJurusan[$jurusan->id] = 0;
    }
    
    foreach($pendaftarans->where('payment_verified', true) as $pendaftaran) {
        $gelombang = $gelombangs->find($pendaftaran->gelombang_id);
        $harga = $gelombang ? $gelombang->harga : 100000;
        $totalPemasukan += $harga;
        
        if (isset($pemasukanPerJurusan[$pendaftaran->jurusan_id])) {
            $pemasukanPerJurusan[$pendaftaran->jurusan_id] += $harga;
        }
    }
    
    return view('dashboard-keuangan', compact('pendaftarans', 'gelombangs', 'jurusans', 'totalPemasukan', 'pemasukanPerJurusan'));
})->name('dashboard.keuangan');

// Admin Routes
Route::get('/admin/dashboard', function() {
    return view('dashboard');
})->name('admin.dashboard');
Route::get('/admin/pendaftaran', function() {
    return view('dashboard');
})->name('admin.pendaftaran.index');


// Halaman pendaftaran siswa - ROUTE ALTERNATIF
Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create.alternatif');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store.alternatif');
Route::get('/pendaftaran/success/{no}', function($no) {
    return view('pendaftaran.success-simple', compact('no'));
})->name('pendaftaran.success');

// Daftar Siswa Routes (bisa diakses admin, panitia, keuangan, dan kepsek)
Route::middleware(['check.role:admin,panitia,keuangan,kepsek'])->group(function () {
    Route::get('/daftar-siswa', [DaftarSiswaController::class, 'index'])->name('daftar-siswa.index');
    Route::get('/daftar-siswa/{id}', [DaftarSiswaController::class, 'show'])->name('daftar-siswa.show');
});

// Routes yang hanya bisa diakses admin dan panitia
Route::middleware(['check.role:admin,panitia'])->group(function () {
    Route::get('/daftar-siswa/{id}/edit', [DaftarSiswaController::class, 'edit'])->name('daftar-siswa.edit');
    Route::put('/daftar-siswa/{id}', [DaftarSiswaController::class, 'update'])->name('daftar-siswa.update');
    Route::delete('/daftar-siswa/{id}', [DaftarSiswaController::class, 'destroy'])->name('daftar-siswa.destroy');
    Route::patch('/daftar-siswa/{id}/status', [DaftarSiswaController::class, 'updateStatus'])->name('daftar-siswa.update-status');
});

// Routes yang bisa diakses admin, panitia, keuangan, dan kepsek
Route::middleware(['check.role:admin,panitia,keuangan,kepsek'])->group(function () {
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::post('/keuangan/verify/{id}', [KeuanganController::class, 'verifyPayment'])->name('keuangan.verify');
});

// Route laporan keuangan (dapat diakses admin, panitia, keuangan, dan kepsek)
Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->middleware('check.role:admin,panitia,keuangan,kepsek')->name('laporan.keuangan');

// Routes program keahlian (tanpa middleware untuk sementara)
Route::get('/program-keahlian', [ProgramKeahlianController::class, 'index'])->name('program-keahlian.index');
Route::post('/program-keahlian', [ProgramKeahlianController::class, 'store'])->name('program-keahlian.store');
Route::put('/program-keahlian/{id}', [ProgramKeahlianController::class, 'update'])->name('program-keahlian.update');
Route::delete('/program-keahlian/{id}', [ProgramKeahlianController::class, 'destroy'])->name('program-keahlian.destroy');
Route::post('/program-keahlian/{id}/transfer-and-delete', [ProgramKeahlianController::class, 'transferAndDelete'])->name('program-keahlian.transfer-and-delete');

// Routes khusus admin
Route::middleware(['check.role:admin'])->group(function () {
    Route::get('/admin/gelombang', [GelombangController::class, 'index'])->name('admin.gelombang.index');
    Route::post('/admin/gelombang', [GelombangController::class, 'store'])->name('admin.gelombang.store');
    Route::put('/admin/gelombang/{id}', [GelombangController::class, 'update'])->name('admin.gelombang.update');
    Route::delete('/admin/gelombang/{id}', [GelombangController::class, 'destroy'])->name('admin.gelombang.destroy');
});

// Routes yang bisa diakses admin dan kepsek
Route::middleware(['check.role:admin,kepsek'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// Dashboard Siswa Route
Route::get('/dashboard-siswa/{email}', function($email) {
    $user = \App\Models\User::where('email', $email)->first();
    $pendaftaran = null;
    
    if ($user) {
        $pendaftaran = \App\Models\Pendaftaran::with(['user', 'jurusan', 'gelombang'])
            ->where('user_id', $user->id)
            ->first();
    }
    
    return view('dashboard-siswa', compact('pendaftaran'));
})->name('dashboard.siswa');

// Cek Status Routes
Route::get('/cek-status', [CekStatusController::class, 'showLoginForm'])->name('cek-status.login');
Route::post('/cek-status', [CekStatusController::class, 'login']);
Route::get('/cek-status/dashboard/{id}', [CekStatusController::class, 'dashboard'])->name('cek-status.dashboard');
Route::post('/cek-status/upload-payment/{id}', [CekStatusController::class, 'uploadPayment'])->name('cek-status.upload-payment');

// Route verifikasi untuk panitia
Route::get('/verifikasi', function() {
    $pendaftarans = \App\Models\Pendaftaran::with(['user', 'jurusan', 'gelombang'])->get();
    return view('verifikasi.index', compact('pendaftarans'));
})->middleware('check.role:panitia')->name('verifikasi.index');

