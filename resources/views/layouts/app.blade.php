<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Peminjaman Alat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f9ff;
            margin: 0;
            overflow: hidden;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(90deg, #229ED9, #1b8ec6);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1100;
            height: 56px;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            width: 250px;
            height: calc(100vh - 56px);
            background: linear-gradient(180deg, #ffffff, #eaf4ff);
            border-right: 1px solid #dde9f7;
            transition: all 0.3s ease;
            overflow-y: auto;
            padding-top: 20px;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #1e3a5f;
            font-weight: 500;
            margin-bottom: 6px;
            border-radius: 10px;
            padding: 10px 15px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover {
            background: #d6ecff;
            color: #0d6efd;
            transform: translateX(4px);
        }

        /* ===== CONTENT ===== */
        .content-wrapper {
            position: fixed;
            top: 56px;
            left: 250px;
            right: 0;
            bottom: 0;
            padding: 30px;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .sidebar-collapsed { left: -250px; }
        .content-expanded { left: 0 !important; }

        @media (max-width: 768px) {
            .sidebar { left: -250px; }
            .sidebar.show { left: 0; }
            .content-wrapper { left: 0; }
        }

        .btn-danger {
            background: #ff4d4f;
            border: none;
            border-radius: 8px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        * {
            transition: all 0.2s ease;
        }

        /* =====================================================
           TAMBAHAN: DASHBOARD FOTO + OVERLAY
        ====================================================== */

        .dashboard-card {
            position: relative;
            background: url('{{ asset('img/bg-dashboard.jpg') }}') center/cover no-repeat;
            overflow: hidden;
            color: #1e293b;
        }

        .dashboard-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                rgba(255,255,255,0.85),
                rgba(255,255,255,0.75)
            );
            z-index: 1;
        }

        .dashboard-card > * {
            position: relative;
            z-index: 2;
        }

        /* ================= DARK MODE ================= */

        body.dark-mode {
            background: #0f172a;
            color: #e2e8f0;
        }

        body.dark-mode .navbar {
            background: linear-gradient(90deg, #0f172a, #1e293b);
        }

        body.dark-mode .sidebar {
            background: #1e293b;
            border-right: 1px solid #334155;
        }

        body.dark-mode .sidebar .nav-link {
            color: #e2e8f0;
        }

        body.dark-mode .sidebar .nav-link:hover {
            background: #334155;
            color: #38bdf8;
        }

        body.dark-mode .card {
            background: #1e293b;
            color: #e2e8f0;
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
        }

        body.dark-mode .form-control {
            background: #334155;
            color: #ffffff;
            border: 1px solid #475569;
        }

        body.dark-mode .form-control:focus {
            background: #334155;
            color: #ffffff;
        }

        /* ===== OVERLAY FOTO JADI GELAP SAAT DARK ===== */
        body.dark-mode .dashboard-card::before {
            background: linear-gradient(
                rgba(0,0,0,0.65),
                rgba(0,0,0,0.75)
            );
        }

        body.dark-mode .dashboard-card {
            color: #e2e8f0;
        }

        /* ===== FIX TABEL DARK MODE ===== */

        body.dark-mode table,
        body.dark-mode table th,
        body.dark-mode table td {
            color: #e2e8f0 !important;
        }

        body.dark-mode thead {
            background-color: #273449 !important;
        }

        body.dark-mode .table > :not(caption) > * > * {
            background-color: #1e293b !important;
        }

        body.dark-mode .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: #243041 !important;
        }

        body.dark-mode .table-hover tbody tr:hover {
            background-color: #334155 !important;
        }

        body.dark-mode .btn-light {
            background: #334155;
            color: #ffffff;
            border: none;
        }

        /* =====================================================
           TAMBAHAN: PAGINATION & INFO TEXT DARK MODE
        ====================================================== */

        body.dark-mode .text-muted {
            color: #cbd5e1 !important;
        }

        body.dark-mode .pagination .page-link {
            background-color: #1e293b;
            color: #e2e8f0;
            border: 1px solid #334155;
        }

        body.dark-mode .pagination .page-link:hover {
            background-color: #334155;
            color: #ffffff;
        }

        body.dark-mode .pagination .page-item.active .page-link {
            background-color: #38bdf8;
            border-color: #38bdf8;
            color: #0f172a;
        }

        body.dark-mode .pagination .page-item.disabled .page-link {
            background-color: #1e293b;
            color: #64748b;
            border-color: #334155;
        }

    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            <span class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white">
                <button class="btn btn-sm btn-light" id="toggleSidebar">☰</button>
                Aplikasi Peminjaman Alat
            </span>

            @if(Auth::check())
                <div class="d-flex align-items-center gap-3 text-white">

                    <button class="btn btn-sm btn-light" id="themeToggle">🌙</button>

                    <span>
                        Halo, <strong>{{ Auth::user()->name }}</strong>
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">
                            Logout
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </nav>

    <!-- SIDEBAR (TIDAK DIUBAH) -->
    <div class="sidebar p-3" id="sidebar">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link" href="/dashboard">Dashboard</a>
            </li>

            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.user.index') }}" class="nav-link">Manajemen User</a>
                </li>
            @endif

            <li class="nav-item">
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('admin.alat.index') }}">Data Alat</a>
                @elseif(auth()->user()->role === 'peminjam')
                    <a class="nav-link" href="{{ route('peminjam.alat') }}">Manajemen Alat</a>
                @endif
            </li>

            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.kategori.index') }}">Kategori</a>
                </li>
            @endif

            <li class="nav-item">
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('admin.peminjaman.index') }}">Monitoring Peminjaman</a>
                @elseif(auth()->user()->role === 'petugas')
                    <a class="nav-link" href="{{ route('petugas.peminjaman') }}">Approve/Reject Peminjaman</a>
                @elseif(auth()->user()->role === 'peminjam')
                    <a class="nav-link" href="{{ route('peminjam.peminjaman') }}">Daftar Peminjaman</a>
                @endif
            </li>

            <li class="nav-item">
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('admin.pengembalian.index') }}">Pengembalian</a>
                @elseif(auth()->user()->role === 'petugas')
                    <a class="nav-link" href="{{ route('petugas.pengembalian') }}">Monitoring Pengembalian</a>
                @endif
            </li>

            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.aktivitas.index') }}" class="nav-link">Log Aktivitas</a>
                </li>
            @endif

            @if(auth()->user()->role === 'petugas')
                <li class="nav-item">
                    <a href="{{ route('petugas.laporan.index') }}" class="nav-link">Laporan</a>
                </li>
            @endif

        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content-wrapper" id="content">
        @yield('content')
    </div>

    <!-- SCRIPT -->
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const themeToggle = document.getElementById('themeToggle');

        document.addEventListener("DOMContentLoaded", function () {

            const sidebarState = localStorage.getItem("sidebar");
            const savedTheme = localStorage.getItem("theme");

            if (sidebarState === "collapsed" && window.innerWidth > 768) {
                sidebar.classList.add("sidebar-collapsed");
                content.classList.add("content-expanded");
            }

            if (savedTheme === "dark") {
                document.body.classList.add("dark-mode");
                themeToggle.innerHTML = "☀️";
            }
        });

        toggleBtn.addEventListener('click', function () {

            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('sidebar-collapsed');
                content.classList.toggle('content-expanded');

                localStorage.setItem("sidebar",
                    sidebar.classList.contains('sidebar-collapsed') ? "collapsed" : "expanded"
                );
            }
        });

        themeToggle.addEventListener("click", function () {

            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
                themeToggle.innerHTML = "☀️";
            } else {
                localStorage.setItem("theme", "light");
                themeToggle.innerHTML = "🌙";
            }
        });
    </script>

</body>
</html>
