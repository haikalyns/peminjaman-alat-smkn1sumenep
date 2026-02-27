@extends('layouts.app')

@section('title', 'Data User')

@section('content')
<h3>Data User</h3>

<a href="{{ route('admin.user.create') }}" class="btn btn-primary mb-3">Tambah User</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        @foreach($users as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    @php
                        $roleClass = match ($u->role) {
                            'admin' => 'bg-danger',
                            'petugas' => 'bg-success',
                            'peminjam' => 'bg-primary',
                            default => 'bg-secondary'
                        };
                    @endphp

                    <span class="badge {{ $roleClass }}">
                        {{ ucfirst($u->role) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.user.edit', $u->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.user.destroy', $u->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus user?')">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
    </table>
@endsection