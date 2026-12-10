<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — @zahranmarket</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-zahranmarket.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #6C4AB6 0%, #20243A 100%);
            min-height: 100vh;
        }
        .btn-zm-primary {
            background-color: #6C4AB6;
            border-color: #6C4AB6;
            color: #FFFFFF;
            font-weight: 700;
            border-radius: 50px;
        }
        .btn-zm-primary:hover {
            background-color: #56369B;
            border-color: #56369B;
            color: #FFFFFF;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5" style="max-width: 440px; width: 100%;">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo @zahranmarket" width="56" height="56" class="mb-3">
            <h1 class="h4 fw-bold mb-1" style="color: #20243A;">Login Admin @zahranmarket</h1>
            <p class="text-muted small mb-0">Masuk untuk mengelola produk dan kategori UMKM</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3 small">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email Admin</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="admin@zahranmarket.id" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" placeholder="••••••••" required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-zm-primary w-100 py-2 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
            </button>

            <div class="text-center">
                <a href="{{ route('home') }}" class="small text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>
</body>
</html>
