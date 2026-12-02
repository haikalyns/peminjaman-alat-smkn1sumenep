@extends('layouts.app')

@section('title', 'Data Alat')

@section('content')
    <h3>Data Alat</h3>

    <a href="{{ route('admin.alat.create') }}"class="btn btn-primary mb-3">
        Tambah Alat
    </a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- TAMBAHAN ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($alat as $alt)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $alt->nama_alat }}</td>
                    <td>{{ $alt->stok }}</td>
                    <td>{{ optional($alt->kategori)->nama_kategori ?? '-' }}</td>
                    <td>{{ $alt->kondisi }}</td>
                    <td>
                        <a href="{{ route('admin.alat.edit', $alt->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.alat.destroy', $alt->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Data alat belum ada</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection