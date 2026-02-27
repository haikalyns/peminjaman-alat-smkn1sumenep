<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Peminjaman Alat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('img/bgsmk.png') }}') no-repeat center center fixed;
            background-size: cover;
            transition: all 0.3s ease;
        }

        /* Overlay putih gradasi */
        .overlay {
            min-height: 100vh;
            background: linear-gradient(
                rgba(255,255,255,0.95),
                rgba(255,255,255,0.88)
            );
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
        }

        /* Card */
        .login-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            padding: 35px;
            width: 100%;
            max-width: 420px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #229ED9;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: #1b8ec6;
        }

        .form-control {
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .login-title {
            font-weight: 600;
            color: #1e3a5f;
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
            background: linear-gradient(
                rgba(0,0,0,0.80),
                rgba(0,0,0,0.88)
            );
        }

        body.dark-mode .login-card {
            background: #1e293b;
            color: #e2e8f0;
            box-shadow: 0 20px 45px rgba(0,0,0,0.5);
        }

        body.dark-mode .login-title {
            color: #38bdf8;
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

        body.dark-mode .text-muted {
            color: #cbd5e1 !important;
        }

        body.dark-mode label {
            color: #e2e8f0;
        }

        body.dark-mode .btn-primary {
            background: #38bdf8;
        }

        body.dark-mode .btn-primary:hover {
            background: #0ea5e9;
        }

    </style>
</head>
<body>

<div class="overlay">

    <div class="card login-card">

        <!-- LOGO + TITLE -->
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                <img src="{{ asset('img/logosmk.png') }}" alt="Logo" height="45">
                <h4 class="login-title mb-0">Login</h4>
            </div>
            <small class="text-muted">
                Aplikasi Peminjaman Alat
            </small>
        </div>

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       required autofocus>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>
                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>

        </form>

    </div>

</div>

<!-- AUTO DARK MODE FROM LOCALSTORAGE -->
<script>
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }
</script>

</body>
</html>
