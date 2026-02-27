<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Alat;
use App\Models\Pengembalian;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'alat_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    /**
     * ======================
     * RELATIONSHIP
     * ======================
     */
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    /**
     * ======================
     * ACCESSOR (FORMAT TANGGAL TANPA JAM)
     * ======================
     */

    // tanggal pinjam (tanpa jam)
    public function getTanggalPinjamOnlyAttribute()
    {
        return $this->tanggal_pinjam
            ? Carbon::parse($this->tanggal_pinjam)->format('d-m-Y')
            : '-';
    }

    // tanggal kembali (tanpa jam)
    public function getTanggalKembaliOnlyAttribute()
    {
        return $this->tanggal_kembali
            ? Carbon::parse($this->tanggal_kembali)->format('d-m-Y')
            : '-';
    }

    public function isTerlambat()
{
    if ($this->status !== 'dipinjam' || !$this->tanggal_kembali) {
        return false;
    }

    $today = \Carbon\Carbon::today();
    $jatuhTempo = \Carbon\Carbon::parse($this->tanggal_kembali)->startOfDay();

    return $today->greaterThan($jatuhTempo);
}

}
