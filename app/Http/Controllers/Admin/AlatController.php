<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use App\Models\Peminjaman;

class AlatController extends Controller
{


    public function index()
    {
        $alat = Alat::with('kategori')->get();
        return view('admin.alat.dashboard', compact('alat'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat'   => 'required',
            'stok'        => 'required|integer',
            'kategori_id' => 'required|exists:kategoris,id',
            'kondisi'     => 'required',
        ]);

        Alat::create($request->all());

        AktivitasLog::create([
            'user_id' => $request->user()->id,
            'role'    => 'admin',
            'aksi'    => 'Admin menambahkan alat',
        ]);

        return redirect()->route('admin.alat.index')
            ->with('success', 'Data alat berhasil ditambahkan');
    }

    public function edit(Alat $alat)
    {
        $kategoris = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_alat'   => 'required',
            'stok'        => 'required|integer',
            'kategori_id' => 'required|exists:kategoris,id',
            'kondisi'     => 'required',
        ]);

        $alat->update($request->all());

        return redirect()->route('admin.alat.index')
            ->with('success', 'Data alat berhasil diperbarui');
    }

    public function destroy(Alat $alat)
    {
        // ðŸ”´ CEK apakah alat sedang dipakai di peminjaman
        $cek = Peminjaman::where('alat_id', $alat->id)->exists();

        if ($cek) {
            return redirect()->route('admin.alat.index')
                ->with('error', 'Alat tidak bisa dihapus karena sedang dipinjam');
        }

        AktivitasLog::create([
            'user_id' => auth()->id(),
            'role'    => 'admin',
            'aksi'    => 'Admin menghapus alat',
        ]);
        $alat->delete();

        return redirect()->route('admin.alat.index')
            ->with('success', 'Data alat berhasil dihapus');
    }
}
