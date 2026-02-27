<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\AktivitasLog;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * 🔹 LIHAT DAFTAR ALAT
     * ❗ BLOKIR JIKA ADA KETERLAMBATAN
     */
    public function alat()
    {
        $user = auth()->user();

        // cek keterlambatan
        $terlambat = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->get()
            ->contains(function ($p) {
                return Carbon::today()
                    ->greaterThan(Carbon::parse($p->tanggal_kembali)->startOfDay());
            });

        if ($terlambat) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda masih memiliki alat yang terlambat dikembalikan.');
        }

        $alats = Alat::where('stok', '>', 0)->get();
        return view('peminjam.alat', compact('alats'));
    }

    /**
     * 🔹 PEMINJAMAN SAYA
     */
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('peminjam.peminjaman', compact('peminjaman'));
    }

    /**
     * 🔹 AJUKAN PEMINJAMAN
     * ❗ DOUBLE PROTECTION (kalau user bypass URL)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // 🔥 Cek lagi sebelum simpan
        $terlambat = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->get()
            ->contains(function ($p) {
                return Carbon::today()
                    ->greaterThan(Carbon::parse($p->tanggal_kembali)->startOfDay());
            });

        if ($terlambat) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda masih memiliki alat yang terlambat dikembalikan.');
        }

        $request->validate([
            'alat_id'         => 'required|exists:alats,id',
            'jumlah'          => 'required|integer|min:1',
            'tanggal_kembali' => [
                'required',
                'date',
                'after_or_equal:' . now()->toDateString(),
                'before_or_equal:' . now()->addDays(7)->toDateString(),
            ],
        ]);

        Peminjaman::create([
            'user_id'         => $user->id,
            'alat_id'         => $request->alat_id,
            'jumlah'          => $request->jumlah,
            'tanggal_pinjam'  => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'menunggu',
        ]);

        AktivitasLog::create([
            'user_id' => $user->id,
            'role'    => 'peminjam',
            'aksi'    => 'Peminjam mengajukan peminjaman alat',
        ]);

        return redirect()
            ->route('peminjam.peminjaman')
            ->with('success', 'Peminjaman berhasil diajukan');
    }

    /**
     * 🔹 AJUKAN PENGEMBALIAN
     */
    public function ajukanPengembalian(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Alat belum dipinjam atau sudah dikembalikan');
        }

        // kembalikan stok
        $alat = $peminjaman->alat;
        $alat->stok += $peminjaman->jumlah;
        $alat->save();

        $peminjaman->update([
            'status'          => 'dikembalikan',
            'tanggal_kembali' => now(), // tanggal real
        ]);

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'role'    => 'peminjam',
            'aksi'    => 'Peminjam mengembalikan alat',
        ]);

        return back()->with('success', 'Alat berhasil dikembalikan');
    }
}
