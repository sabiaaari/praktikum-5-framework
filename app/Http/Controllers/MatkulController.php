<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    // 1. Menampilkan semua data (Sudah Anda buat)
    public function index()
    {
        $matkul = Matkul::all();
        return view('matkul.index', compact('matkul'));
    }

    // 2. Menampilkan form tambah data
    public function create()
    {
        return view('matkul.create');
    }

    // 3. Menyimpan data baru ke database
    public function store(Request $request)
    {
        // Menyimpan data langsung ke database
        Matkul::create($request->all());
        
        // Mengarahkan kembali ke halaman index
        return redirect()->route('matkul.index');
    }

    // 4. Menampilkan form edit data berdasarkan ID
    public function edit($id)
    {
        $matkul = Matkul::findOrFail($id); // Cari data, jika tidak ada munculkan 404
        return view('matkul.edit', compact('matkul'));
    }

    // 5. Menyimpan perubahan data ke database
    public function update(Request $request, $id)
    {
        $matkul = Matkul::findOrFail($id);
        $matkul->update($request->all()); // Update data
        
        return redirect()->route('matkul.index');
    }

    // 6. Menghapus data dari database
    public function destroy($id)
    {
        $matkul = Matkul::findOrFail($id);
        $matkul->delete(); // Hapus data
        
        return redirect()->route('matkul.index');
    }
}
