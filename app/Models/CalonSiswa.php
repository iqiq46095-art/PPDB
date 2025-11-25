<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalonSiswa extends Model
{
    use HasFactory;
    protected $fillable = [
        'nisn', 'nama', 'email', 'no_hp', 'asal_sekolah',
        'jenis_kelamin', 'tanggal_lahir', 'alamat'
    ];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'calon_id');
    }
}
