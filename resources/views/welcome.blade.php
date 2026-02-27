<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Peminjaman Alat | SMK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('img/bgsmk.png') }}') no-repeat center center fixed;
            background-size: cover;
            transition: all 0.3s ease;
        }

        .overlay {
            background-color: rgba(255, 255, 255, 0.88);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* ===== NAVBAR & FOOTER BIRU TELEGRAM ===== */
        .navbar-custom {
            background: linear-gradient(90deg, #229ED9, #1b8ec6);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .footer-custom {
            background: linear-gradient(90deg, #229ED9, #1b8ec6);
            transition: all 0.3s ease;
        }

        /* Button Style */
        .btn-primary {
            background: #229ED9;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: #1b8ec6;
        }

        .btn-outline-light {
            border-radius: 8px;
        }

        * {
            transition: all 0.2s ease;
        }

        /* ================= DARK MODE ================= */

        body.dark-mode {
            background: url('{{ asset('img/bgsmk.png') }}') no-repeat center center fixed;
            background-size: cover;
        }

        body.dark-mode .overlay {
            background-color: rgba(0, 0, 0, 0.80);
        }

        body.dark-mode h1,
        body.dark-mode p,
        body.dark-mode strong {
            color: #e2e8f0 !important;
        }

        body.dark-mode .text-muted {
            color: #cbd5e1 !important;
        }

        body.dark-mode .navbar-custom {
            background: linear-gradient(90deg, #0f172a, #1e293b);
        }

        body.dark-mode .footer-custom {
            background: linear-gradient(90deg, #0f172a, #1e293b);
        }

        body.dark-mode .btn-outline-light {
            border-color: #e2e8f0;
            color: #e2e8f0;
        }

        body.dark-mode .btn-outline-light:hover {
            background-color: #334155;
            color: #ffffff;
        }

    </style>
</head>

<body>

    <div class="overlay">

        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="{{ asset('img/logosmk.png') }}" alt="Logo" height="35" class="me-2">
                    <strong>Peminjaman Alat</strong>
                </a>

                <div class="ms-auto">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">
                        Login
                    </a>
                    {{-- <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        Register
                    </a> --}}
                </div>
            </div>
        </nav>

        <!-- HERO -->
        <section class="py-5">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-md-6">
                        <h1 class="fw-bold mb-3">
                            Aplikasi Peminjaman Alat
                        </h1>
                        <p class="text-muted mb-4">
                            Sistem peminjaman alat berbasis web untuk memudahkan pengelolaan
                            data alat, peminjaman, dan pengembalian di sekolah.
                        </p>

                        <a href="{{ route('login') }}" class="btn btn-primary me-2">
                            Login
                        </a>
                    </div>

                    <div class="col-md-6 text-center">
                        <img src="{{ asset('img/alat.png') }}" alt="Ilustrasi"
                             class="img-fluid" style="max-height: 375px;">
                    </div>

                </div>
            </div>
        </section>

        <footer class="footer-custom text-white text-center py-2 fixed-bottom">
            <small>
                © {{ date('Y') }} Aplikasi Peminjaman Alat — UKK SMK
            </small>
        </footer>

    </div>

    <!-- AUTO DARK MODE FROM LOCALSTORAGE -->
    <script>
        if (localStorage.getItem("theme") === "dark") {
            document.body.classList.add("dark-mode");
        }
    </script>

</body>

</html>
