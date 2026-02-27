@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    /* ===============================================
       DASHBOARD PRODUCTION STYLE
    =============================================== */

    .dashboard-bg {
        min-height: calc(100vh - 70px);
        position: relative;
        background: url("{{ asset('img/dashb.png') }}") center/cover no-repeat;
        padding: 60px 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    /* Overlay Light Mode */
    .dashboard-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            rgba(255, 255, 255, 0.88),
            rgba(255, 255, 255, 0.80)
        );
        backdrop-filter: blur(2px);
        z-index: 1;
        transition: all 0.4s ease;
    }

    .dashboard-content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        text-align: center;
        color: #2c3e50;
        padding: 40px;
        border-radius: 20px;
        backdrop-filter: blur(6px);
        background: rgba(255, 255, 255, 0.35);
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
    }

    .dashboard-content h1 {
        font-weight: 700;
        font-size: 2.6rem;
        margin-bottom: 10px;
    }

    .dashboard-content h3 {
        font-weight: 600;
        margin-bottom: 30px;
        color: #4e73df;
    }

    .dashboard-content p {
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    /* ===============================================
       DARK MODE PRODUCTION
    =============================================== */

    body.dark-mode .dashboard-bg::before {
        background: linear-gradient(
            rgba(0, 0, 0, 0.75),
            rgba(0, 0, 0, 0.85)
        );
        backdrop-filter: blur(4px);
    }

    body.dark-mode .dashboard-content {
        color: #e2e8f0;
        background: rgba(30, 41, 59, 0.45);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }

    body.dark-mode .dashboard-content h3 {
        color: #38bdf8;
    }

</style>

@if(auth()->user()->role === 'peminjam' && ($adaTerlambat ?? false))
    <div class="alert alert-danger">
        ⚠️ Anda belum mengembalikan alat yang sudah melewati jatuh tempo.
        Silakan KEMBALIKAN terlebih dahulu.
    </div>
@endif

@php
    $role = auth()->user()->role;

    $judulRole = match ($role) {
        'admin'    => 'Dashboard Admin',
        'petugas'  => 'Dashboard Petugas',
        'peminjam' => 'Dashboard Peminjam',
        default    => 'Dashboard',
    };

    $deskripsiRole = match ($role) {
        'admin'    => 'Anda memiliki akses penuh untuk mengelola data alat, pengguna, serta memantau seluruh aktivitas sistem.',
        'petugas'  => 'Anda bertugas memverifikasi dan menyetujui peminjaman serta memantau proses pengembalian alat.',
        'peminjam' => 'Anda dapat mengajukan peminjaman alat dan melakukan pengembalian secara mandiri melalui sistem.',
        default    => '',
    };
@endphp

<div class="dashboard-bg">
    <div class="dashboard-content">

        <h1>{{ $judulRole }}</h1>

        <h3>
            Selamat Datang di Aplikasi Peminjaman Alat<br>
            SMKN 1 Sumenep
        </h3>

        <p>
            Aplikasi Peminjaman Alat SMKN 1 Sumenep merupakan sistem informasi
            yang dirancang untuk memudahkan proses pengelolaan peminjaman dan
            pengembalian alat secara digital, cepat, dan terstruktur.
        </p>

        <p>
            {{ $deskripsiRole }}
        </p>

        <p>
            Melalui aplikasi ini, seluruh proses peminjaman dapat tercatat dengan
            rapi, transparan, dan dapat dipantau sesuai dengan peran masing-masing
            pengguna dalam sistem.
        </p>

        <p class="mt-4">
            <strong>
                Gunakan menu navigasi di samping untuk mulai menggunakan fitur
                sesuai dengan peran Anda.
            </strong>
        </p>

    </div>
</div>

@endsection
