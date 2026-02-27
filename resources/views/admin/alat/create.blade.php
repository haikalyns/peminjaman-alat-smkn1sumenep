@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('content')
<h3>Tambah Alat</h3>

<a href="{{ route('admin.alat.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('admin.alat.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Alat</label>
        <input type="text" name="nama_alat" class="form-control" value="{{ old('nama_alat') }}">
        @error('nama_alat')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" value="{{ old('stok') }}">
        @error('stok')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategoris as $kategori)
            <option value="{{ $kategori->id }}">
                {{ $kategori->nama_kategori }}
            </option>
        @endforeach
    </select>
</div>


    <div class="mb-3">
        <label class="form-label">Kondisi</label>
        <select name="kondisi" class="form-control">
            <option value="">-- Pilih Kondisi --</option>
            <option value="Baik">Baik</option>
        </select>
        @error('kondisi')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
