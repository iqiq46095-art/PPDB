<?php
// Script untuk memperbaiki data siswa yang jurusan_id-nya kosong atau tidak valid

require_once 'vendor/autoload.php';

// Load Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pendaftaran;
use App\Models\Jurusan;

echo "Memeriksa data siswa yang jurusan_id-nya kosong atau tidak valid...\n";

// Ambil semua pendaftaran
$pendaftarans = Pendaftaran::all();
$jurusans = Jurusan::all();

echo "Total pendaftaran: " . $pendaftarans->count() . "\n";
echo "Total jurusan tersedia: " . $jurusans->count() . "\n";

// Cek pendaftaran yang jurusan_id-nya null atau tidak valid
$invalidJurusan = $pendaftarans->filter(function($p) use ($jurusans) {
    return is_null($p->jurusan_id) || !$jurusans->contains('id', $p->jurusan_id);
});

echo "Pendaftaran dengan jurusan_id tidak valid: " . $invalidJurusan->count() . "\n";

if ($invalidJurusan->count() > 0) {
    echo "\nData yang bermasalah:\n";
    foreach ($invalidJurusan as $p) {
        echo "- ID: {$p->id}, No: {$p->no_pendaftaran}, Nama: {$p->user->name}, Jurusan ID: {$p->jurusan_id}\n";
    }
    
    // Perbaiki dengan mengset ke jurusan pertama yang tersedia
    $firstJurusan = $jurusans->first();
    if ($firstJurusan) {
        echo "\nMemperbaiki data dengan mengset ke jurusan: {$firstJurusan->nama} (ID: {$firstJurusan->id})\n";
        
        foreach ($invalidJurusan as $p) {
            $p->update(['jurusan_id' => $firstJurusan->id]);
            echo "- Diperbaiki: {$p->no_pendaftaran}\n";
        }
        
        echo "\nSelesai! Semua data sudah diperbaiki.\n";
    } else {
        echo "\nTidak ada jurusan tersedia untuk perbaikan!\n";
    }
} else {
    echo "\nSemua data sudah valid!\n";
}

echo "\nSelesai.\n";
?>