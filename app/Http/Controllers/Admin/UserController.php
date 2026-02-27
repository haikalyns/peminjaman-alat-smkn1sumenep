<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Peminjaman; // 🔥 tambahkan ini
use App\Models\AktivitasLog; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas,peminjam',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        AktivitasLog::create([
    'user_id' => $request->user()->id,
    'role'    => 'admin',
    'aksi'    => 'Admin menambahkan user',
]);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,petugas,peminjam',
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        AktivitasLog::create([
    'user_id' => auth()->id(),
    'role'    => 'admin',
    'aksi'    => 'Admin menghapus user',
]);
        // ❌ Tidak boleh hapus diri sendiri
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // ❌ Cek apakah user masih meminjam alat
        $masihPinjam = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($masihPinjam) {
            return back()->with('error', 'User tidak bisa dihapus karena masih meminjam alat.');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
}
