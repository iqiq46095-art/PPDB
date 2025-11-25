# Sinkronisasi Data Keuangan PPDB

## Perubahan yang Dilakukan

### 1. Dashboard Keuangan (`dashboard-keuangan.blade.php`)
- **Sebelum**: Menggunakan harga dummy Rp 100.000 untuk semua perhitungan
- **Sesudah**: Menggunakan harga dari tabel `gelombangs` berdasarkan gelombang pendaftaran siswa
- **Perubahan**:
  - Total pemasukan dihitung berdasarkan harga gelombang yang sebenarnya
  - Tabel ringkasan per jurusan menggunakan data dinamis dari database
  - Link laporan mengarah ke halaman laporan keuangan

### 2. Kelola Pembayaran (`keuangan/index.blade.php`)
- **Sebelum**: Total pemasukan menggunakan perhitungan dummy
- **Sesudah**: Total pemasukan dihitung berdasarkan harga gelombang yang sebenarnya

### 3. Controller Keuangan (`KeuanganController.php`)
- **Ditambahkan**: Perhitungan total pemasukan berdasarkan harga gelombang
- **Import**: Menambahkan `use App\Models\Gelombang;`
- **Logika**: Mengiterasi semua pendaftaran terverifikasi dan menjumlahkan harga gelombang

### 4. Route Dashboard Keuangan (`web.php`)
- **Ditambahkan**: Logika perhitungan pemasukan per jurusan
- **Data**: Mengirim data `totalPemasukan` dan `pemasukanPerJurusan` ke view

### 5. Laporan Keuangan (`laporan/keuangan.blade.php`)
- **Grafik**: Menggunakan data harga gelombang yang dinamis
- **Tabel**: Menampilkan nama jurusan secara dinamis dari database
- **Label**: Grafik menggunakan nama jurusan dari database

## Struktur Data yang Digunakan

### Tabel Gelombang
```sql
- id
- nama
- tanggal_mulai
- tanggal_selesai
- status
- harga (kolom yang digunakan untuk perhitungan)
```

### Tabel Pendaftaran
```sql
- gelombang_id (foreign key ke tabel gelombangs)
- payment_verified (boolean untuk status verifikasi)
- jurusan_id (foreign key ke tabel jurusans)
```

## Logika Perhitungan Pemasukan

```php
$totalPemasukan = 0;
foreach($pendaftarans->where('payment_verified', true) as $pendaftaran) {
    $gelombang = $gelombangs->find($pendaftaran->gelombang_id);
    $harga = $gelombang ? $gelombang->harga : 100000; // fallback ke 100000 jika tidak ada data
    $totalPemasukan += $harga;
}
```

## Manfaat Perubahan

1. **Akurasi Data**: Data keuangan sekarang mencerminkan harga sebenarnya dari setiap gelombang
2. **Fleksibilitas**: Harga dapat berbeda untuk setiap gelombang pendaftaran
3. **Konsistensi**: Dashboard dan laporan menggunakan sumber data yang sama
4. **Dinamis**: Nama jurusan dan data lainnya diambil langsung dari database

## Testing

Untuk memastikan perubahan berfungsi dengan baik:

1. Pastikan tabel `gelombangs` memiliki data harga yang valid
2. Verifikasi beberapa pembayaran siswa
3. Cek dashboard keuangan dan laporan keuangan
4. Bandingkan total pemasukan di kedua halaman (harus sama)

## Catatan Penting

- Jika data gelombang tidak memiliki harga, sistem akan menggunakan fallback Rp 100.000
- Perhitungan hanya dilakukan untuk pendaftaran dengan `payment_verified = true`
- Semua format mata uang menggunakan format Indonesia (Rp xxx.xxx.xxx)