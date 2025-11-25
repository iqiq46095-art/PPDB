<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    
    protected $fillable = [
        'user_id',
        'no_pendaftaran',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'latitude',
        'longitude',
        'alamat_detail',
        'asal_sekolah',
        'tahun_lulus',
        'jurusan_id',
        'gelombang_id',
        'no_hp',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'no_hp_ortu',
        'alamat_ortu',
        'pas_foto',
        'ijazah',
        'kartu_keluarga',
        'akte_kelahiran',
        'bukti_transfer',
        'payment_method',
        'payment_verified',
        'payment_notes',
        'nama_pengirim',
        'jumlah_transfer',
        'tanggal_transfer',
        'bank_pengirim',
        'catatan_pembayaran',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tahun_lulus' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke jurusan
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    /**
     * Relasi ke gelombang
     */
    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    /**
     * Scope untuk pendaftaran menunggu
     */
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'MENUNGGU');
    }

    /**
     * Accessor untuk status lengkap
     */
    public function getStatusLengkapAttribute()
    {
        $statuses = [
            'MENUNGGU' => 'Menunggu Verifikasi',
            'TERVERIFIKASI' => 'Terverifikasi',
            'DITERIMA' => 'Diterima',
            'DITOLAK' => 'Ditolak'
        ];
        
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Accessor untuk jenis kelamin lengkap
     */
    public function getJenisKelaminLengkapAttribute()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Accessor untuk usia
     */
    public function getUsiaAttribute()
    {
        return $this->tanggal_lahir ? now()->diffInYears($this->tanggal_lahir) : null;
    }
}