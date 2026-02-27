{{-- @extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-bg {
        min-height: calc(100vh - 70px); /* aman untuk SB Admin */
        background:
            linear-gradient(
                rgba(255, 255, 255, 0.88),
                rgba(255, 255, 255, 0.88)
            ),
            url("{{ asset('img/dashb.png') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 60px 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dashboard-content {
        max-width: 900px;
        text-align: center;
        color: #343a40;
    }

    .dashboard-content h1 {
        font-weight: 700;
        font-size: 2.4rem;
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
</style>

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
        <h3>Selamat Datang di Aplikasi Peminjaman Alat<br>SMKN 1 Sumenep</h3>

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
@endsection --}}
