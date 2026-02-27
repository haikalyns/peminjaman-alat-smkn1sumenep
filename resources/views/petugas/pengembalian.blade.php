@extends('layouts.app')

@section('title', 'Pengembalian Alat')

@section('content')
    <h3>Pengembalian Alat</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $p)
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
                    {{-- <td>
                        @php
                            $today = \Carbon\Carbon::today();
                            $jatuhTempo = null;

                            if (!empty($p->tanggal_kembali)) {
                                $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay();
                            }
                        @endphp

                        @if($jatuhTempo)

                            {{-- tampilkan tanggalnya --}}
                            {{-- {{ $jatuhTempo->format('d-m-Y') }}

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

                        @else
                            -
                        @endif
                    </td> --}} 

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


                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- <a href="{{ route('petugas.laporan.index') }}" class="btn btn-success mb-3">
        🖨 Cetak Laporan
    </a> --}}

@endsection