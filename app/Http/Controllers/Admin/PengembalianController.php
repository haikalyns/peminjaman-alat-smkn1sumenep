<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\AktivitasLog;
use App\Models\Alat;
use App\Models\Pengembalian;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * 📌 TABEL PENGEMBALIAN (DATA DIPINJAM)
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->whereIn('status', ['dipinjam'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('admin.pengembalian.dashboard', compact('peminjaman'));
    }

    /**
     * 📌 KEMBALIKAN ALAT LANGSUNG DARI TABEL
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        // 1️⃣ Tambah stok alat
        $alat = $peminjaman->alat;
        $alat->stok += $peminjaman->jumlah;
        $alat->save();

        // 2️⃣ Update peminjaman
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => Carbon::now()
        ]);

        // 3️⃣ Simpan ke tabel pengembalian (jika belum ada)
        Pengembalian::firstOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'tanggal_kembali' => Carbon::now(),
                'kondisi_kembali' => 'baik'
            ]
        );

        AktivitasLog::create([
    'user_id' => auth()->id(),
    'role'    => 'admin',
    'aksi'    => 'Mengembalikan alat',
]);

        return back()->with('success', 'Alat berhasil dikembalikan');
    }
}
