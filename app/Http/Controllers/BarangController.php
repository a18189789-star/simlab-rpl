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
        return view('barang.create');
    }

    // Memvalidasi input lalu menyimpan ke MySQL
    public function store(Request $request)
    {
        // Logika simpan akan dibuat di tahap selanjutnya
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