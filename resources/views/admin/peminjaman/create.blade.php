@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<h3 class="mb-4">Tambah Peminjaman Alat</h3>

{{-- ALERT ERROR --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form method="POST" action="{{ route('admin.peminjaman.store') }}">
    @csrf

    {{-- PILIH USER --}}
<div class="mb-3">
    <label class="form-label fw-bold">Pilih Peminjam</label>
    <select name="user_id" class="form-control" required>
        <option value="">-- Pilih User --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">
                {{ $user->name }}
            </option>
        @endforeach
    </select>
</div>


    {{-- PILIH ALAT --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Pilih Alat</label>
        <select name="alat_id" class="form-control" required>
            @foreach($alats as $alat)
                <option value="{{ $alat->id }}">
                    {{ $alat->nama_alat }}
                    (Stok: {{ $alat->stok }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- JUMLAH --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Jumlah Dipinjam</label>
        <input type="number"
               name="jumlah"
               class="form-control"
               min="1"
               placeholder="Masukkan jumlah alat"
               required>
    </div>

    {{-- TOMBOL --}}
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            Simpan Peminjaman
        </button>

        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</form>
@endsection
