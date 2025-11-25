<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    use HasFactory;
    
    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'status', 'harga'];
    
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
    
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
