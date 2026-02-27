<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AktivitasLog extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'aksi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ===============================
     | ACCESSOR TANGGAL SAJA (TANPA JAM)
     |===============================*/
    public function getCreatedAtOnlyAttribute()
    {
        return Carbon::parse($this->created_at)->format('d-m-Y');
    }
}
