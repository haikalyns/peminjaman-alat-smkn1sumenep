@extends('layouts.app')

@section('content')
<h3>Tambah Pengembalian</h3>

<form method="POST" action="{{ route('admin.pengembalian.store') }}">
@csrf

<div class="mb-3">
    <label>Peminjaman</label>
    <select name="peminjaman_id" class="form-control" required>
        <option value="">-- Pilih Peminjaman --</option>
        @foreach($peminjamans as $p)
            <option value="{{ $p->id }}">
                {{ $p->alat->nama_alat }} | {{ $p->jumlah }} unit
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Tanggal Kembali</label>
    <input type="date" name="tanggal_kembali" class="form-control" required>
</div>

<div class="mb-3">
    <label>Kondisi Kembali</label>
    <input type="text" name="kondisi_kembali" class="form-control" required>
</div>



<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary">Kembali</a>

</form>
@endsection
