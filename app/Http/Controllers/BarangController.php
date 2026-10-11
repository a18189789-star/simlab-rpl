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
        // Mengambil data barang beserta relasi kategorinya
        $barangs = Barang::with('kategori')->latest()->get();
        return view('barang.index', compact('barangs'));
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
        // Ambil data kategori untuk pilihan dropdown
        $kategoris = Kategori::all();
        // Tampilkan halaman edit dengan membawa data barang yang dipilih dan daftar kategori
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    // Memvalidasi data ubah lalu memperbarui di MySQL
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kategori_id' => 'required',
            // Pengecualian unique untuk ID barang yang sedang diubah agar tidak error
            'kode_barang' => 'required|max:20|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|max:150',
            'spesifikasi' => 'nullable',
            'stok' => 'required|numeric|min:0',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status' => 'required|in:Tersedia,Dipinjam,Maintenance',
        ]);

        $barang->update($validated);
        
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    // Menghapus data barang
    public function destroy(Barang $barang)
    {
        $barang->delete();
        
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus!');
    }
}