<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bangunan; 

class BangunanController extends Controller
{
    /**
     * Menampilkan daftar bangunan.
     */
    public function index()
    {
        $bangunans = Bangunan::all();
        return view('bangunan.index', compact('bangunans'));
    }

    /**
     * Menampilkan form tambah bangunan.
     */
    public function create()
    {
        return view('bangunan.create');
    }

    /**
     * Menyimpan data bangunan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alamat'      => 'required',
            'luas_kamar'  => 'required|numeric',
            'jenis_kamar' => 'required|in:laki-laki,perempuan,campuran',
            'is_full'     => 'required',
            'harga'       => 'required|numeric',
        ], [
            'alamat.required'      => 'Alamat harus diisi.',
            'luas_kamar.required'  => 'Luas kamar harus diisi.',
            'luas_kamar.numeric'   => 'Luas kamar harus berupa angka.',
            'jenis_kamar.required' => 'Jenis kamar harus diisi.',
            'jenis_kamar.in'       => 'Jenis Kelamin harus laki-laki, perempuan, atau campuran.',
            'is_full.required'     => 'Status ketersediaan harus diisi.',
            'harga.required'       => 'Harga harus diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
        ]);

        // Menggunakan $request->all() lebih praktis jika $fillable sudah diatur di Model
        Bangunan::create($request->all());

        return redirect()->route('bangunan.index')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit bangunan.
     */
    public function edit($id) 
    {
        $bangunan = Bangunan::findOrFail($id); // findOrFail agar error 404 jika ID tidak ada
        return view('bangunan.edit', compact('bangunan'));
    }

    /**
     * Memperbarui data bangunan yang sudah ada.
     */
    public function update(Request $request, $id) 
    {
        $bangunan = Bangunan::findOrFail($id);

        $request->validate([
            'alamat'      => 'required',
            'luas_kamar'  => 'required|numeric',
            'jenis_kamar' => 'required|in:laki-laki,perempuan,campuran',
            'is_full'     => 'required',
            'harga'       => 'required|numeric',
        ], [
            'alamat.required'      => 'Alamat harus diisi.',
            'luas_kamar.required'  => 'Luas kamar harus diisi.',
            'luas_kamar.numeric'   => 'Luas kamar harus berupa angka.',
            'jenis_kamar.required' => 'Jenis kamar harus diisi.',
            'jenis_kamar.in'       => 'Jenis Kelamin harus laki-laki, perempuan, atau campuran.',
            'is_full.required'     => 'Status ketersediaan harus diisi.',
            'harga.required'       => 'Harga harus diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
        ]);

        $bangunan->update($request->all());

        return redirect()->route('bangunan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(String $id)
    {
        Bangunan::destroy($id);
        return redirect()->route('bangunan.index')->with('success', 'Data berhasil dihapus!');
    }

    

}