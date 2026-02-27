@extends('layouts.app')

@section('title', 'Peminjaman Masuk')

@section('content')
<h3>Peminjaman Masuk</h3>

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
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peminjaman as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->alat->nama_alat }}</td>
            <td>{{ $p->jumlah }}</td>
            <td>
                <span class="badge bg-warning">{{ $p->status }}</span>
            </td>
            <td>
                <form action="{{ route('petugas.peminjaman.approve', $p->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button name="status" value="dipinjam" class="btn btn-success btn-sm">
                        Setujui
                    </button>

                    <button name="status" value="ditolak" class="btn btn-danger btn-sm">
                        Tolak
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
