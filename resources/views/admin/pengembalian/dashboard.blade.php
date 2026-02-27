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
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->alat->nama_alat }}</td>
            <td>{{ $p->jumlah }}</td>
            <td>{{ $p->tanggal_pinjam_only }}</td>
            <td>
                @if($p->status === 'dipinjam')
                <form action="{{ route('admin.pengembalian.kembalikan', $p->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success btn-sm">
                        Kembalikan
                    </button>
                </form>
                @else
                    <span class="badge bg-success">Dikembalikan</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
