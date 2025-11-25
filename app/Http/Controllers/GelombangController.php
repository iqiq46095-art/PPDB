<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gelombang;

class GelombangController extends Controller
{
    public function index()
    {
        $gelombangs = Gelombang::orderBy('created_at', 'desc')->get();
        return view('admin.gelombang.index', compact('gelombangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
            'harga' => 'required|integer|min:0'
        ]);

        // Jika status aktif, nonaktifkan gelombang lain
        if ($request->status == 'aktif') {
            Gelombang::where('status', 'aktif')->update(['status' => 'nonaktif']);
        }

        Gelombang::create($request->all());
        return redirect()->back()->with('success', 'Gelombang berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
            'harga' => 'required|integer|min:0'
        ]);

        $gelombang = Gelombang::findOrFail($id);

        // Jika status aktif, nonaktifkan gelombang lain
        if ($request->status == 'aktif') {
            Gelombang::where('id', '!=', $id)->where('status', 'aktif')->update(['status' => 'nonaktif']);
        }

        $gelombang->update($request->all());
        return redirect()->back()->with('success', 'Gelombang berhasil diperbarui');
    }

    public function destroy($id)
    {
        Gelombang::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Gelombang berhasil dihapus');
    }
}