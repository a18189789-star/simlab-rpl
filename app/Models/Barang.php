<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $guarded = ['id'];

    // Relasi ke tabel kategoris
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}