# Test Sinkronisasi Data Jurusan

## Status Perbaikan ✅

### File yang Sudah Diperbaiki:

1. **✅ `resources/views/pendaftaran/create.blade.php`**
   - Menghapus pilihan jurusan hardcoded
   - Menggunakan `@foreach($jurusans as $jurusan)` untuk data dinamis

2. **✅ `resources/views/pendaftaran/daftar-baru.blade.php`**
   - Mengganti pilihan jurusan statis dengan data dari database
   - Menggunakan loop `@foreach($jurusans as $jurusan)`

3. **✅ `resources/views/pendaftaran/multi-step.blade.php`**
   - Sudah menggunakan data dinamis dari awal
   - Tidak perlu perubahan

4. **✅ `resources/views/daftar-siswa/edit.blade.php`**
   - Sudah menggunakan data dinamis dari awal
   - Tidak perlu perubahan

5. **✅ `app/Http/Controllers/ProgramKeahlianController.php`**
   - Menambahkan validasi penghapusan jurusan
   - Menambahkan fitur transfer siswa

6. **✅ `resources/views/program-keahlian/index.blade.php`**
   - Menambahkan modal transfer siswa
   - Menambahkan validasi JavaScript

## Cara Test Sinkronisasi:

### Test 1: Tambah Jurusan Baru
1. Login sebagai admin
2. Masuk ke menu "Program Keahlian"
3. Klik "Tambah Jurusan"
4. Tambahkan jurusan baru (misal: "Teknik Otomotif")
5. Simpan
6. Buka halaman pendaftaran siswa
7. **Hasil yang diharapkan**: Jurusan baru muncul di dropdown

### Test 2: Edit Nama Jurusan
1. Di menu "Program Keahlian", edit nama jurusan yang sudah ada
2. Ubah nama (misal: dari "PPLG" menjadi "Rekayasa Perangkat Lunak")
3. Simpan
4. Buka halaman pendaftaran siswa
5. **Hasil yang diharapkan**: Nama jurusan terupdate di dropdown

### Test 3: Hapus Jurusan Tanpa Siswa
1. Buat jurusan baru yang belum ada siswa
2. Coba hapus jurusan tersebut
3. **Hasil yang diharapkan**: Jurusan berhasil dihapus

### Test 4: Hapus Jurusan dengan Siswa
1. Pilih jurusan yang sudah ada siswa terdaftar
2. Coba hapus jurusan tersebut
3. **Hasil yang diharapkan**: Muncul modal untuk transfer siswa

### Test 5: Transfer Siswa
1. Lanjutkan dari Test 4
2. Pilih jurusan tujuan untuk transfer
3. Klik "Transfer & Hapus Jurusan"
4. **Hasil yang diharapkan**: 
   - Siswa berpindah ke jurusan baru
   - Jurusan lama terhapus
   - Muncul notifikasi sukses

## Verifikasi Database:

```sql
-- Cek data jurusan
SELECT * FROM jurusans;

-- Cek data pendaftaran dan relasi jurusan
SELECT p.id, u.name, j.nama as jurusan 
FROM pendaftaran p 
JOIN users u ON p.user_id = u.id 
JOIN jurusans j ON p.jurusan_id = j.id;

-- Cek foreign key constraint
SHOW CREATE TABLE pendaftaran;
```

## Checklist Akhir:

- [x] Form pendaftaran menggunakan data dinamis dari database
- [x] Tidak ada lagi pilihan jurusan hardcoded
- [x] Penambahan jurusan langsung terlihat di form pendaftaran
- [x] Pengeditan jurusan langsung terupdate di form pendaftaran
- [x] Penghapusan jurusan dengan validasi
- [x] Fitur transfer siswa sebelum hapus jurusan
- [x] Foreign key constraint untuk integritas data
- [x] Notifikasi error/success yang informatif

## Kesimpulan:

✅ **MASALAH SUDAH TERATASI**

Sekarang sistem sudah sepenuhnya sinkron:
- Data jurusan di program keahlian = data jurusan di form pendaftaran
- Tidak ada lagi data statis/hardcoded
- Sistem aman dari data orphan
- Admin dapat mengelola jurusan dengan fleksibel