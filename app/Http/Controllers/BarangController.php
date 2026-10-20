<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    // Menampilkan dashboard metrik
    public function dashboard()
    {
        // Total seluruh unit inventaris
        $totalAset = Barang::sum('stok');

        // Total stok barang yang tersedia
        $unitTersedia = Barang::where('status', 'Tersedia')
            ->sum('stok');

        // Total stok barang yang dipinjam atau maintenance
        $unitDipinjamMaintenance = Barang::whereIn('status', [
            'Dipinjam',
            'Maintenance',
        ])->sum('stok');

        return view('dashboard', compact(
            'totalAset',
            'unitTersedia',
            'unitDipinjamMaintenance'
        ));
    }

    // Menampilkan tabel seluruh inventaris
    public function index()
    {
        $barangs = Barang::with('kategori')->latest()->get();

        return view('barang.index', compact('barangs'));
    }

    // Menampilkan formulir tambah barang
    public function create()
    {
        $kategoris = Kategori::all();

        return view('barang.create', compact('kategoris'));
    }

    // Memvalidasi dan menyimpan barang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => [
                'required',
                'exists:kategoris,id',
            ],
            'kode_barang' => [
                'required',
                'string',
                'max:20',
                'unique:barangs,kode_barang',
            ],
            'nama_barang' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'spesifikasi' => [
                'nullable',
                'string',
            ],
            'stok' => [
                'required',
                'integer',
                'min:0',
            ],
            'kondisi' => [
                'required',
                'in:Baik,Rusak Ringan,Rusak Berat',
            ],
            'status' => [
                'required',
                'in:Tersedia,Dipinjam,Maintenance',
            ],
        ]);

        Barang::create($validated);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    // Menampilkan formulir edit
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();

        return view('barang.edit', compact(
            'barang',
            'kategoris'
        ));
    }

    // Memvalidasi dan memperbarui barang
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kategori_id' => [
                'required',
                'exists:kategoris,id',
            ],
            'kode_barang' => [
                'required',
                'string',
                'max:20',
                Rule::unique('barangs', 'kode_barang')
                    ->ignore($barang->id),
            ],
            'nama_barang' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'spesifikasi' => [
                'nullable',
                'string',
            ],
            'stok' => [
                'required',
                'integer',
                'min:0',
            ],
            'kondisi' => [
                'required',
                'in:Baik,Rusak Ringan,Rusak Berat',
            ],
            'status' => [
                'required',
                'in:Tersedia,Dipinjam,Maintenance',
            ],
        ]);

        $barang->update($validated);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    // Menghapus barang
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus!');
    }
}
