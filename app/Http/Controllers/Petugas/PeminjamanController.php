<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\AktivitasLog;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * 📌 PEMINJAMAN MASUK
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->where('status', 'menunggu')
            ->get();

        return view('petugas.peminjaman', compact('peminjaman'));
    }

    /**
     * 📌 APPROVE / TOLAK
     */
    public function approve(Request $request, Peminjaman $peminjaman)
{
    $request->validate([
        'status' => 'required|in:dipinjam,ditolak'
    ]);

    $alat = $peminjaman->alat;

    // Jika disetujui
    if ($request->status === 'dipinjam') {

        if ($alat->stok < $peminjaman->jumlah) {
            return back()->with('error', 'Stok alat tidak mencukupi');
        }

        $alat->stok -= $peminjaman->jumlah;
        $alat->save();

        $aksi = 'Petugas menyetujui peminjaman alat';
    }

    // Jika ditolak
    if ($request->status === 'ditolak') {

        $aksi = 'Petugas menolak peminjaman alat';
    }

    $peminjaman->update([
        'status' => $request->status
    ]);

    // ✅ LOG AKTIVITAS SESUAI STATUS
    AktivitasLog::create([
        'user_id' => $request->user()->id,
        'role'    => 'petugas',
        'aksi'    => $aksi,
    ]);

    return back()->with('success', 'Status peminjaman diperbarui');
}

    /**
     * 📌 DATA PENGEMBALIAN (HANYA LIHAT)
     */
    public function pengembalian()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->whereIn('status', ['dipinjam', 'dikembalikan'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // ❌ TIDAK BOLEH ADA LOG DI SINI
        return view('petugas.pengembalian', compact('peminjaman'));
    }

    /**
     * 📌 LAPORAN
     */
    public function laporanPengembalian()
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('petugas.laporan.pengembalian', compact('peminjaman'));
    }
}
