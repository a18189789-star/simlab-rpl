<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    // Menampilkan dashboard metrik
    public function dashboard()
    {
        return view('dashboard');
    }

    // Menampilkan tabel data seluruh inventaris
    public function index()
    {
        return view('barang.index');
    }

    // Menampilkan formulir input barang baru
    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    // Memvalidasi input lalu menyimpan ke MySQL
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required',
            'kode_barang' => 'required|max:20|unique:barangs',
            'nama_barang' => 'required|max:150',
            'spesifikasi' => 'nullable',
            'stok' => 'required|numeric|min:0',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status' => 'required|in:Tersedia,Dipinjam,Maintenance',
        ]);

        Barang::create($validated);
        
        // Setelah berhasil, arahkan kembali ke halaman index
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // Menampilkan formulir ubah data
    public function edit(Barang $barang)
    {
        return view('barang.edit');
    }

    // Memvalidasi data ubah lalu memperbarui di MySQL
    public function update(Request $request, Barang $barang)
    {
        // Logika update akan dibuat di tahap selanjutnya
    }

    // Menghapus data barang
    public function destroy(Barang $barang)
    {
        // Logika hapus akan dibuat di tahap selanjutnya
    }
}