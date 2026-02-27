@extends('layouts.app')

@section('title', 'Edit Alat')

@section('content')
<h3>Edit Alat</h3>

<a href="{{ route('admin.alat.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('admin.alat.update', $alat->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Alat</label>
        <input type="text" name="nama_alat" class="form-control"
               value="{{ old('nama_alat', $alat->nama_alat) }}">
        @error('nama_alat')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control"
               value="{{ old('stok', $alat->stok) }}">
        @error('stok')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
    <label>Kategori</label>
    <select name="kategori_id" class="form-control" required>
        @foreach ($kategoris as $k)
            <option value="{{ $k->id }}"
                {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select>
</div>

    <div class="mb-3">
        <label class="form-label">Kondisi</label>
        <select name="kondisi" class="form-control">
            <option value="Baik" {{ $alat->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
            <option value="Rusak Ringan" {{ $alat->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
            <option value="Rusak Berat" {{ $alat->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
        </select>
        @error('kondisi')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('admin.alat.index') }}" class="btn btn-secondary">
        Batal
    </a>
</form>
@endsection
