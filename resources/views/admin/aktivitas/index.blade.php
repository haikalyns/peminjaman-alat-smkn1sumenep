@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<h4>Log Aktivitas Sistem</h4>

<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th width="50">No</th>
            <th>User</th>
            <th>Role</th>
            <th>Aktivitas</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($logs as $log)
        <tr>
            <td>{{ $logs->firstItem() + $loop->index }}</td>
            <td>{{ $log->user->name ?? '-' }}</td>
            <td>
                @php
                    $roleClass = match($log->role) {
                        'admin'    => 'bg-danger',
                        'petugas'  => 'bg-success',
                        'peminjam' => 'bg-primary',
                        'system'  => 'bg-warning',
                        default => 'bg-secondary',
                    };
                @endphp

                <span class="badge {{ $roleClass }}">
                    {{ ucfirst($log->role) }}
                </span>
            </td>
            <td>{{ $log->aksi }}</td>
            <td>{{ $log->created_at_only }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">
                Belum ada aktivitas
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center mt-3">
    {{ $logs->links('pagination::bootstrap-5') }}
</div>
@endsection
