@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<h4>Laporan Peminjaman</h4>

<form method="GET" class="mb-3">
    <div class="row">
        <!-- USER -->
        <div class="col-md-3">
            <label>User</label>
            <select name="user_id" class="form-select">
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- STATUS -->
        <div class="col-md-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="">-- Pilih Status --</option>
                <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
                <option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
            </select>
        </div>

        <!-- TANGGAL -->
        <div class="col-md-3">
            <label>Dari</label>
            <input type="date" name="tanggal_dari" class="form-control"
                   value="{{ request('tanggal_dari') }}">
        </div>

        <div class="col-md-3">
            <label>Sampai</label>
            <input type="date" name="tanggal_sampai" class="form-control"
                   value="{{ request('tanggal_sampai') }}">
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">Filter</button>
        <a href="{{ route('petugas.laporan.index') }}" class="btn btn-secondary">
            Clear Filter
        </a>
        <button formaction="{{ route('petugas.laporan.cetak') }}"
                formtarget="_blank"
                class="btn btn-success">
            Print
        </button>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->user->name }}</td>
            <td>{{ $item->alat->nama_alat }}</td>
            <td>{{ $item->tanggal_pinjam_only }}</td>
            <td>{{ $item->tanggal_kembali_only ?? '-' }}</td>
            <td>{{ ucfirst($item->status) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Data tidak tersedia</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
