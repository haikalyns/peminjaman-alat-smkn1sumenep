<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Peminjaman;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'peminjaman_id',
        'tanggal_kembali',
        'kondisi_kembali',
        
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
