@extends('layouts.app')

@section('content')
<h3>Edit Kategori</h3>

<form method="POST" action="{{ route('admin.kategori.update', $kategori->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori"
               value="{{ $kategori->nama_kategori }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan"
                  class="form-control">{{ $kategori->keterangan }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
