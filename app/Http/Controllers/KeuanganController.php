<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Gelombang;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::with(['user', 'jurusan', 'gelombang']);
        
        // Filter berdasarkan status pembayaran
        if ($request->filled('payment_status')) {
            if ($request->payment_status == 'paid') {
                $query->whereNotNull('bukti_transfer');
            } else {
                $query->whereNull('bukti_transfer');
            }
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })->orWhere('no_pendaftaran', 'like', "%{$search}%");
            });
        }
        
        $pendaftarans = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Hitung total pemasukan berdasarkan harga gelombang untuk yang terverifikasi
        $gelombangs = Gelombang::all();
        $totalPemasukan = 0;
        
        foreach(Pendaftaran::where('payment_verified', true)->with('gelombang')->get() as $pendaftaran) {
            $gelombang = $gelombangs->find($pendaftaran->gelombang_id);
            $totalPemasukan += $gelombang ? $gelombang->harga : 100000;
        }
        
        return view('keuangan.index', compact('pendaftarans', 'totalPemasukan'));
    }
    
    public function verifyPayment(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        $pendaftaran->update([
            'payment_verified' => $request->verified == 'true',
            'payment_notes' => $request->notes
        ]);
        
        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui');
    }
}