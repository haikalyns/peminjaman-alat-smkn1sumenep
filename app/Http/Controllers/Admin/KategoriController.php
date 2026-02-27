<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create($request->all());

        AktivitasLog::create([
    'user_id' => $request->user()->id,
    'role'    => 'admin',
    'aksi'    => 'Admin menambahkan kategori',
]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $kategori->update($request->all());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Kategori $kategori)
{
    AktivitasLog::create([
    'user_id' => auth()->id(),
    'role'    => 'admin',
    'aksi'    => 'Admin menghapus kategori',
]);
    // Cek apakah kategori masih dipakai oleh alat
    if ($kategori->alats()->count() > 0) {
        return back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh alat.');
    }

    $kategori->delete();

    return back()->with('success', 'Kategori berhasil dihapus.');
}

}
