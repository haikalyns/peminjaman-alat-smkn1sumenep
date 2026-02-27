<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\AktivitasLog;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * =========================
     * ADMIN ONLY
     * =========================
     */

    // Tampilkan semua peminjaman
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.peminjaman.dashboard', compact('peminjamans'));
    }

    // Form tambah peminjaman (ADMIN)
    public function create()
    {
        $users = User::where('role', 'peminjam')->get();
        $alats = Alat::where('stok', '>', 0)->get();

        return view('admin.peminjaman.create', compact('users', 'alats'));
    }

    // Simpan peminjaman baru (ADMIN)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'alat_id' => 'required|exists:alats,id',
            'jumlah'  => 'required|integer|min:1',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // ✅ CEK STOK
        if ($alat->stok < $request->jumlah) {
            return back()->with('error', 'Stok alat tidak mencukupi');
        }

        // ✅ LANGSUNG KURANGI STOK (KHUSUS ADMIN)
        $alat->stok -= $request->jumlah;
        $alat->save();

        // ✅ STATUS LANGSUNG DIPINJAM
        Peminjaman::create([
            'user_id'        => $request->user_id,
            'alat_id'        => $request->alat_id,
            'jumlah'         => $request->jumlah,
            'tanggal_pinjam' => now(),
            'status'         => 'dipinjam', // 🔥 INI PERBAIKANNYA
        ]);

        AktivitasLog::create([
    'user_id' => $request->user()->id,
    'role'    => 'admin',
    'aksi'    => 'Mengajukan peminjaman alat',
]);

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Alat berhasil dipinjamkan oleh admin');
    }

    // Hapus data peminjaman
    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }
}
