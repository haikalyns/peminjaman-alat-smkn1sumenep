<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\AktivitasLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
{
    $user = auth()->user();

    $totalAlat = Alat::count();
    $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
    $totalDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

    $logPeminjaman = Peminjaman::with(['alat', 'user'])
        ->latest()
        ->paginate(5);

    $logPengembalian = Peminjaman::with(['alat', 'user'])
        ->where('status', 'dikembalikan')
        ->latest()
        ->paginate(5);

    // ===============================
    // 🔥 KHUSUS ROLE PEMINJAM
    // ===============================

    $peminjamans = collect();
    $adaTerlambat = false;

    if ($user->role === 'peminjam') {

        $peminjamans = Peminjaman::with('alat')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->get();

        $today = Carbon::today();

        foreach ($peminjamans as $p) {

            if ($p->tanggal_kembali) {

                $jatuhTempo = Carbon::parse($p->tanggal_kembali)->startOfDay();

                // ===============================
                // 🔥 HARI TERAKHIR (AUTO LOG)
                // ===============================
                if ($today->equalTo($jatuhTempo)) {

                    $sudahAdaLog = AktivitasLog::where('user_id', $p->user_id)
                        ->where('aksi', 'like', '%Hari terakhir pengembalian alat: ' . $p->alat->nama_alat . '%')
                        ->whereDate('created_at', $today)
                        ->exists();

                    if (!$sudahAdaLog) {
                        AktivitasLog::create([
                            'user_id' => $p->user_id,
                            'role'    => 'system',
                            'aksi'    => 'Hari terakhir pengembalian alat: ' . $p->alat->nama_alat,
                        ]);
                    }
                }

                // ===============================
                // 🔥 TERLAMBAT (AUTO LOG)
                // ===============================
                if ($today->greaterThan($jatuhTempo)) {

                    $adaTerlambat = true;

                    $sudahAdaLog = AktivitasLog::where('user_id', $p->user_id)
                        ->where('aksi', 'like', '%Terlambat mengembalikan alat: ' . $p->alat->nama_alat . '%')
                        ->whereDate('created_at', $today)
                        ->exists();

                    if (!$sudahAdaLog) {
                        AktivitasLog::create([
                            'user_id' => $p->user_id,
                            'role'    => 'system',
                            'aksi'    => 'Terlambat mengembalikan alat: ' . $p->alat->nama_alat,
                        ]);
                    }
                }
            }
        }
    }

    return view('dashboard', compact(
        'totalAlat',
        'totalDipinjam',
        'totalDikembalikan',
        'logPeminjaman',
        'logPengembalian',
        'peminjamans',
        'adaTerlambat'
    ));
}
}
