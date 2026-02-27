<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'nama_alat',
        'stok',
        'kategori_id',
        'kondisi'
    ];

    // RELASI KE KATEGORI (SUDAH BENAR)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // 🔥 TAMBAHAN RELASI KE PEMINJAMAN
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
