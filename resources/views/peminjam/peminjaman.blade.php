@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
    <h3>Peminjaman Saya</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($peminjaman as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->alat->nama_alat }}</td>
                    <td>{{ $p->jumlah }}</td>

                    {{-- tanggal pinjam --}}
                    <td>
                        {{ $p->tanggal_pinjam_only ?? '-' }}
                    </td>

                    {{-- tanggal kembali --}}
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

                    {{-- status --}}
                    <td>
                        @if($p->status === 'menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                        @elseif($p->status === 'dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @elseif($p->status === 'dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>

                    {{-- aksi --}}
                    <td>
                        @if($p->status === 'dipinjam')
                            <form method="POST" action="{{ route('peminjam.pengembalian.ajukan', $p->id) }}">
                                @csrf
                                <button class="btn btn-warning btn-sm">
                                    Kembalikan
                                </button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection