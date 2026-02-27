@extends('layouts.app')

@section('content')
<h3>Data Kategori</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<a href="{{ route('admin.kategori.create') }}" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>

    @foreach($kategoris as $k)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $k->nama_kategori }}</td>
        <td>{{ $k->keterangan }}</td>
        <td>
            <a href="{{ route('admin.kategori.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('admin.kategori.destroy', $k->id) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Hapus kategori?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
