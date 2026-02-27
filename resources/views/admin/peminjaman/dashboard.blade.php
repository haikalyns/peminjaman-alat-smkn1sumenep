@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
    <h3>Data Peminjaman</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary mb-3">
        Tambah Peminjaman
    </a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>

        @foreach($peminjamans as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->alat->nama_alat }}</td>
                <td>{{ $p->jumlah }}</td>
                <td>{{ $p->tanggal_pinjam_only }}</td>
                <td>
                        @php
                            $today = \Carbon\Carbon::today();
                            $jatuhTempo = null;

                            if (!empty($p->tanggal_kembali)) {
                                $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();
                            }
                        @endphp

                        @if($jatuhTempo)
                            {{ $jatuhTempo->format('d-m-Y') }}

                            {{-- 🔥 Notifikasi hanya kalau masih dipinjam --}}
                            @if($p->status === 'dipinjam')
                                <br>

                                @if($today->equalTo($jatuhTempo))
                                    <span class="badge bg-warning text-dark">
                                        Hari Terakhir
                                    </span>

                                @elseif($today->greaterThan($jatuhTempo))
                                    <span class="badge bg-danger">
                                        Lewat {{ $jatuhTempo->diffInDays($today) }} Hari
                                    </span>

                                @else
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @endif
                            @endif

                        @else
                            -
                        @endif
                    </td>
                <td>
                    @if ($p->status === 'menunggu')
                        <span class="badge bg-secondary">Menunggu</span>
                    @elseif ($p->status === 'dipinjam')
                        <span class="badge bg-warning">Dipinjam</span>
                    @elseif ($p->status === 'dikembalikan')
                        <span class="badge bg-success">Dikembalikan</span>
                    @else
                        <span class="badge bg-danger">Ditolak</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection
