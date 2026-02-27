<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Halaman laporan + filter
     */
    public function index(Request $request)
    {
        $users = User::orderBy('name')->get();

        $query = Peminjaman::with(['user', 'alat']);

        // =========================
        // FILTER USER
        // =========================
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // =========================
        // FILTER STATUS
        // =========================
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // =========================
        // FILTER TANGGAL PINJAM
        // =========================
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_pinjam', [
                Carbon::parse($request->tanggal_dari)->startOfDay(),
                Carbon::parse($request->tanggal_sampai)->endOfDay()
            ]);
        }

        $data = $query->orderBy('tanggal_pinjam', 'asc')->get();

        return view('petugas.laporan.index', compact(
            'users',
            'data',
            'request'
        ));
    }

    /**
     * Cetak laporan
     */
    public function cetak(Request $request)
{
    $query = Peminjaman::with(['user', 'alat']);

    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
        $query->whereBetween('tanggal_pinjam', [
            Carbon::parse($request->tanggal_dari)->startOfDay(),
            Carbon::parse($request->tanggal_sampai)->endOfDay()
        ]);
    }

    $data = $query->orderBy('tanggal_pinjam', 'asc')->get();

    // ✅ ambil user terpilih
    $userTerpilih = $request->filled('user_id')
        ? User::find($request->user_id)
        : null;

    return view('petugas.laporan.cetak', compact(
        'data',
        'request',
        'userTerpilih'
    ));
}
}
