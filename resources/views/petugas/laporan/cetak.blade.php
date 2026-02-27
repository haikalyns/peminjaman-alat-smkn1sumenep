<!DOCTYPE html>
<html>

<head>
    <title>Laporan Peminjaman</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <head>
        <title>Laporan Peminjaman</title>

        <style>
            body {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 12px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            table,
            th,
            td {
                border: 1px solid #000;
            }

            th {
                background-color: #f2f2f2;
                text-align: center;
                padding: 6px;
            }

            td {
                padding: 6px;
            }

            h4 {
                margin-bottom: 10px;
            }

            ul {
                margin-bottom: 10px;
            }
        </style>
    </head>

</head>

<body onload="window.print()">

    <h4 class="text-center mb-2">LAPORAN PEMINJAMAN ALAT</h4>
    <p class="text-center">SMKN 1 SUMENEP</p>

    <hr>

    <ul>
        <li>
            <strong>User:</strong>
            {{ $userTerpilih ? $userTerpilih->name : 'Semua User' }}
        </li>

        <li>
            <strong>Status:</strong>
            {{ $request->status ? ucfirst($request->status) : 'Semua Status' }}
        </li>

        <li>
            <strong>Tanggal:</strong>
            {{ $request->tanggal_dari ?? '-' }} s/d {{ $request->tanggal_sampai ?? '-' }}
        </li>
    </ul>


    <table class="table table-bordered mt-3">
        <thead class="table-secondary">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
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
                    <td colspan="5" class="text-center">Data tidak tersedia</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>