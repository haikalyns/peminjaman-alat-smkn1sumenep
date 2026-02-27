<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AktivitasLogController;

/*
|--------------------------------------------------------------------------
| PETUGAS CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use App\Http\Controllers\Petugas\LaporanController;

/*
|--------------------------------------------------------------------------
| PEMINJAM CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT (SEMUA ROLE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin'     => redirect()->route('admin.dashboard'),
        'petugas'   => redirect()->route('petugas.dashboard'),
        'peminjam'  => redirect()->route('peminjam.dashboard'),
        default     => abort(403),
    };
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE (SEMUA ROLE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkRole:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('alat', AlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('pengembalian', PengembalianController::class);
        Route::resource('user', UserController::class)->except('show');

        Route::patch(
            'pengembalian/{peminjaman}/kembalikan',
            [PengembalianController::class, 'kembalikan']
        )->name('pengembalian.kembalikan');

        Route::resource('peminjaman', AdminPeminjamanController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        Route::get('/aktivitas', [AktivitasLogController::class, 'index'])
            ->name('aktivitas.index');
    });

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkRole:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // 🔥 Sekarang pakai DashboardController juga
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/peminjaman', [PetugasPeminjamanController::class, 'index'])
            ->name('peminjaman');

        Route::patch('/peminjaman/{peminjaman}', [PetugasPeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::get('/pengembalian', [PetugasPeminjamanController::class, 'pengembalian'])
            ->name('pengembalian');

        Route::patch('/pengembalian/{peminjaman}', [PetugasPeminjamanController::class, 'kembalikan'])
            ->name('pengembalian.kembalikan');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');
    });

/*
|--------------------------------------------------------------------------
| PEMINJAM
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkRole:peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {

        // 🔥 Sekarang pakai DashboardController juga
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/alat', [PeminjamPeminjamanController::class, 'alat'])
            ->name('alat');

        Route::get('/peminjaman', [PeminjamPeminjamanController::class, 'index'])
            ->name('peminjaman');

        Route::post('/peminjaman', [PeminjamPeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        Route::post('/pengembalian/{peminjaman}', [PeminjamPeminjamanController::class, 'ajukanPengembalian'])
            ->name('pengembalian.ajukan');
    });
