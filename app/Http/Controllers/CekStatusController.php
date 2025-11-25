<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\User;

class CekStatusController extends Controller
{
    public function showLoginForm()
    {
        return view('cek-status.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'no_pendaftaran' => 'required',
            'nisn' => 'required'
        ]);

        $pendaftaran = Pendaftaran::with(['user', 'jurusan', 'gelombang'])
            ->where('no_pendaftaran', $request->no_pendaftaran)
            ->where('nisn', $request->nisn)
            ->first();

        if (!$pendaftaran) {
            return back()->withErrors(['error' => 'Nomor pendaftaran atau NISN tidak ditemukan']);
        }

        return redirect()->route('cek-status.dashboard', $pendaftaran->id);
    }

    public function dashboard($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'jurusan', 'gelombang'])
            ->findOrFail($id);

        return view('cek-status.dashboard', compact('pendaftaran'));
    }

    public function uploadPayment(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Only allow upload if status is DITERIMA
        if ($pendaftaran->status !== 'DITERIMA') {
            return back()->with('error', 'Upload bukti pembayaran hanya dapat dilakukan setelah diterima.');
        }

        // Store the file
        $filePath = $request->file('bukti_transfer')->store('bukti-pembayaran', 'public');
        
        // Update pendaftaran
        $pendaftaran->update([
            'bukti_transfer' => $filePath
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}