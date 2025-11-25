# Perbaikan Sinkronisasi Data Jurusan

## Masalah yang Diperbaiki

1. **Inkonsistensi Data Jurusan**: Daftar jurusan di program keahlian tidak sama dengan yang ada di form pendaftaran siswa
2. **Penghapusan Jurusan**: Saat jurusan di program keahlian dihapus, data pendaftaran siswa masih memiliki referensi ke jurusan yang sudah tidak ada
3. **Pilihan Jurusan Hardcoded**: Form pendaftaran memiliki pilihan jurusan yang hardcoded dan tidak sinkron dengan database

## Solusi yang Diterapkan

### 1. Sinkronisasi Data Jurusan
- **File yang diubah**: `resources/views/pendaftaran/create.blade.php`
- **Perubahan**: Menghapus pilihan jurusan hardcoded dan menggunakan data dari database secara konsisten
- **Sebelum**: Pilihan jurusan hardcoded dengan ID 1-5
- **Sesudah**: Pilihan jurusan dinamis dari database menggunakan `@foreach($jurusans as $jurusan)`

### 2. Validasi Penghapusan Jurusan
- **File yang diubah**: `app/Http/Controllers/ProgramKeahlianController.php`
- **Perubahan**: Menambahkan validasi sebelum menghapus jurusan
- **Fitur baru**: 
  - Cek apakah ada siswa yang terdaftar di jurusan tersebut
  - Jika ada siswa, tampilkan pesan error dan cegah penghapusan
  - Jika tidak ada siswa, izinkan penghapusan

### 3. Fitur Transfer Siswa
- **File yang diubah**: 
  - `resources/views/program-keahlian/index.blade.php`
  - `app/Http/Controllers/ProgramKeahlianController.php`
  - `routes/web.php`
- **Fitur baru**:
  - Modal untuk transfer siswa ke jurusan lain
  - Fungsi `transferAndDelete()` untuk memindahkan siswa sebelum menghapus jurusan
  - Validasi JavaScript untuk mencegah penghapusan jurusan yang masih memiliki siswa

### 4. Foreign Key Constraint
- **File yang dibuat**: `database/migrations/2025_01_21_000001_add_foreign_key_constraints_to_pendaftaran_table.php`
- **Perubahan**:
  - Menambahkan foreign key constraint pada kolom `jurusan_id` di tabel `pendaftaran`
  - Mengubah tipe data kolom `jurusan_id` dari `integer` ke `unsignedBigInteger`
  - Menambahkan constraint `onDelete('restrict')` untuk mencegah penghapusan jurusan yang masih memiliki referensi

### 5. Perbaikan UI/UX
- **File yang diubah**: `resources/views/program-keahlian/index.blade.php`
- **Perubahan**:
  - Menambahkan notifikasi error untuk kasus penghapusan yang gagal
  - Menambahkan modal transfer siswa dengan UI yang user-friendly
  - Menambahkan konfirmasi JavaScript yang lebih informatif

## Cara Kerja Sistem Baru

### Skenario 1: Menghapus Jurusan Tanpa Siswa
1. Admin klik tombol hapus pada jurusan
2. Sistem cek apakah ada siswa di jurusan tersebut
3. Jika tidak ada siswa, tampilkan konfirmasi penghapusan
4. Jika admin konfirmasi, jurusan dihapus

### Skenario 2: Menghapus Jurusan dengan Siswa
1. Admin klik tombol hapus pada jurusan yang memiliki siswa
2. Sistem tampilkan modal transfer siswa
3. Admin pilih jurusan tujuan untuk memindahkan siswa
4. Sistem transfer semua siswa ke jurusan tujuan
5. Setelah transfer selesai, jurusan dihapus
6. Tampilkan notifikasi sukses dengan jumlah siswa yang dipindahkan

### Skenario 3: Pendaftaran Siswa Baru
1. Siswa mengisi form pendaftaran
2. Pilihan jurusan diambil langsung dari database (tabel `jurusans`)
3. Jika admin menambah/mengubah jurusan di program keahlian, perubahan langsung terlihat di form pendaftaran
4. Data tersimpan dengan referensi yang valid ke tabel jurusan

## Keuntungan Sistem Baru

1. **Konsistensi Data**: Semua pilihan jurusan selalu sinkron antara program keahlian dan form pendaftaran
2. **Integritas Data**: Foreign key constraint memastikan tidak ada data orphan
3. **Fleksibilitas**: Admin dapat mengelola jurusan dengan aman tanpa merusak data siswa
4. **User Experience**: Interface yang lebih informatif dan user-friendly
5. **Data Migration**: Siswa dapat dipindahkan ke jurusan lain sebelum jurusan dihapus

## File yang Terpengaruh

### File yang Diubah:
1. `app/Http/Controllers/ProgramKeahlianController.php`
2. `resources/views/program-keahlian/index.blade.php`
3. `resources/views/pendaftaran/create.blade.php`
4. `resources/views/layouts/admin.blade.php`
5. `routes/web.php`
6. `database/migrations/2025_01_20_000001_add_location_to_pendaftarans_table.php`

### File yang Dibuat:
1. `database/migrations/2025_01_21_000001_add_foreign_key_constraints_to_pendaftaran_table.php`

## Testing

Untuk memastikan sistem berfungsi dengan baik:

1. **Test Sinkronisasi**: 
   - Tambah jurusan baru di program keahlian
   - Cek apakah muncul di form pendaftaran
   
2. **Test Penghapusan Aman**:
   - Coba hapus jurusan yang tidak memiliki siswa
   - Pastikan berhasil dihapus
   
3. **Test Validasi Penghapusan**:
   - Coba hapus jurusan yang memiliki siswa
   - Pastikan muncul modal transfer siswa
   
4. **Test Transfer Siswa**:
   - Transfer siswa ke jurusan lain
   - Pastikan data siswa terupdate dengan benar
   
5. **Test Foreign Key**:
   - Pastikan tidak bisa menghapus jurusan langsung dari database jika masih ada referensi

## Catatan Penting

- Backup database sebelum menjalankan migration
- Pastikan semua migration dijalankan dengan benar
- Test fitur transfer siswa di environment development terlebih dahulu
- Monitor performa sistem setelah penambahan foreign key constraint