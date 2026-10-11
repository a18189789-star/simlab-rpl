<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Komputer & Laptop', 'deskripsi' => 'Aset berupa PC workstation dan laptop praktik'],
            ['nama_kategori' => 'Perangkat Jaringan', 'deskripsi' => 'Aset seperti router, switch, dan access point'],
            ['nama_kategori' => 'Alat Perkabelan', 'deskripsi' => 'Aset seperti crimping tool, LAN tester, dan kabel'],
            ['nama_kategori' => 'Multimedia', 'deskripsi' => 'Aset seperti proyektor, kamera, dan audio'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}