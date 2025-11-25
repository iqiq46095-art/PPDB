# Sinkronisasi Data Dashboard Kepala Sekolah

## Perubahan yang Dilakukan

### 1. Dashboard Kepala Sekolah (`dashboard-kepsek.blade.php`)
- **Sebelum**: Menggunakan data hardcoded untuk jurusan dan gelombang
- **Sesudah**: Menggunakan data dinamis dari database
- **Perubahan**:
  - Jumlah program keahlian menggunakan `$jurusans->count()`
  - Tabel ringkasan menggunakan loop `@foreach` untuk jurusan dan gelombang
  - Header tabel gelombang menggunakan nama dari database
  - Link evaluasi mengarah ke halaman program keahlian

### 2. Laporan Kepala Sekolah (`laporan/kepsek.blade.php`)
- **Sebelum**: Nama jurusan hardcoded dan grafik menggunakan ID jurusan tetap
- **Sesudah**: Menggunakan data dinamis dari relasi database
- **Perubahan**:
  - Nama jurusan menggunakan `$pendaftaran->jurusan->nama`
  - Nama gelombang menggunakan `$pendaftaran->gelombang->nama`
  - Grafik menggunakan loop untuk label dan data jurusan

### 3. Route Dashboard Kepsek (`web.php`)
- **Ditambahkan**: Data `$jurusans` dan `$gelombangs` dikirim ke view
- **Import**: Menggunakan model Jurusan dan Gelombang

## Struktur Data yang Digunakan

### Tabel Jurusan
```sql
- id
- nama
- deskripsi
- kuota
```

### Tabel Gelombang
```sql
- id
- nama
- tanggal_mulai
- tanggal_selesai
- status
- harga
```

### Relasi Pendaftaran
```sql
- jurusan_id (foreign key ke tabel jurusans)
- gelombang_id (foreign key ke tabel gelombangs)
```

## Logika Dinamis

### Dashboard Kepsek
```php
// Jumlah program keahlian dinamis
{{ $jurusans->count() }}

// Tabel per jurusan dan gelombang
@foreach($jurusans as $jurusan)
    @foreach($gelombangs as $gelombang)
        {{ $pendaftarans->where('jurusan_id', $jurusan->id)->where('gelombang_id', $gelombang->id)->count() }}
    @endforeach
@endforeach
```

### Laporan Kepsek
```php
// Nama jurusan dari relasi
{{ $pendaftaran->jurusan->nama ?? '-' }}

// Nama gelombang dari relasi
{{ $pendaftaran->gelombang->nama ?? 'Gelombang ' . $pendaftaran->gelombang_id }}

// Grafik dinamis
labels: [@foreach($jurusans as $jurusan)'{{ $jurusan->nama }}'@endforeach]
data: [@foreach($jurusans as $jurusan){{ $pendaftarans->where('jurusan_id', $jurusan->id)->count() }}@endforeach]
```

## Manfaat Perubahan

1. **Fleksibilitas**: Dashboard dapat menampilkan jurusan dan gelombang baru tanpa perubahan kode
2. **Akurasi**: Data selalu sinkron dengan database
3. **Maintainability**: Tidak perlu update manual saat ada perubahan data master
4. **Konsistensi**: Semua dashboard menggunakan sumber data yang sama

## Testing

Untuk memastikan perubahan berfungsi:

1. Tambah/hapus jurusan di menu Program Keahlian
2. Tambah/hapus gelombang di menu admin
3. Cek dashboard kepsek - harus menampilkan data terbaru
4. Cek laporan kepsek - nama jurusan dan gelombang harus sesuai database
5. Grafik harus menampilkan semua jurusan yang ada

## Catatan Penting

- Jika relasi jurusan/gelombang tidak ada, akan menampilkan fallback value
- Grafik akan menyesuaikan jumlah data berdasarkan jurusan yang ada
- Tabel header akan menyesuaikan dengan jumlah gelombang aktif
- Semua perubahan bersifat backward compatible