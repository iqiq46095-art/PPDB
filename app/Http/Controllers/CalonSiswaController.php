<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use Illuminate\Http\Request;

class CalonSiswaController extends Controller
{
    public function index()
    {
        $data = CalonSiswa::all();
        return view('calonsiswa.index', compact('data'));
    }

    public function create()
    {
        return view('calonsiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:calon_siswas,nisn',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        CalonSiswa::create($request->all());
        return redirect()->route('calonsiswa.index')->with('success', 'Data calon siswa berhasil ditambahkan!');
    }

    public function edit(CalonSiswa $calonsiswa)
    {
        return view('calonsiswa.edit', compact('calonsiswa'));
    }

    public function update(Request $request, CalonSiswa $calonsiswa)
    {
        $request->validate([
            'nisn' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        $calonsiswa->update($request->all());
        return redirect()->route('calonsiswa.index')->with('success', 'Data calon siswa berhasil diubah!');
    }

    public function destroy(CalonSiswa $calonsiswa)
    {
        $calonsiswa->delete();
        return redirect()->route('calonsiswa.index')->with('success', 'Data calon siswa berhasil dihapus!');
    }
}
