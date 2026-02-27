@extends('layouts.app')

@section('title', 'Daftar Alat')

@section('content')
    <h3>Daftar Alat</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Stok</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali (Rencana)</th>
            </tr>
        </thead>

        <tbody>
            @foreach($alats as $alat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $alat->nama_alat }}</td>
                    <td>{{ $alat->stok }}</td>

                    {{-- tanggal pinjam otomatis --}}
                    <td>{{ now()->format('d-m-Y') }}</td>

                    <td>
                        <form method="POST" action="{{ route('peminjam.peminjaman.store') }}">
                            @csrf

                            <input type="hidden" name="alat_id" value="{{ $alat->id }}">

                            {{-- jumlah --}}
                            <input type="number" name="jumlah" min="1" max="{{ $alat->stok }}" class="form-control mb-2"
                                required>

                            {{-- tanggal kembali rencana --}}
                            <input type="date" name="tanggal_kembali" class="form-control" min="{{ now()->toDateString() }}"
                                max="{{ now()->addDays(7)->toDateString() }}">


                            <button class="btn btn-primary btn-sm w-100">
                                Pinjam
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection