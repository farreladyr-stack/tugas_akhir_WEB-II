<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard — @zahranmarket')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-zahranmarket.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --zm-primary: #6C4AB6;
            --zm-primary-dark: #56369B;
            --zm-accent: #FF9F43;
            --zm-bg: #F8F9FC;
            --zm-text: #20243A;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--zm-bg);
            color: var(--zm-text);
        }

        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: #20243A;
            color: #FFFFFF;
        }

        .admin-nav-link {
            color: rgba(255, 255, 255, 0.78);
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .admin-nav-link:hover,
        .admin-nav-link.active {
            background: #6C4AB6;
            color: #FFFFFF;
        }

        .btn-zm-primary {
            background-color: var(--zm-primary);
            border-color: var(--zm-primary);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 50px;
        }

        .btn-zm-primary:hover {
            background-color: var(--zm-primary-dark);
            border-color: var(--zm-primary-dark);
            color: #FFFFFF;
        }

        .stat-card {
            border-radius: 18px;
            border: 1px solid #E8ECF4;
            background: #FFFFFF;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="d-lg-flex">
        <!-- Sidebar -->
        <aside class="admin-sidebar p-4 d-flex flex-column flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5 mb-4">
                <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo" width="36" height="36">
                <span>@zahranmarket</span>
            </a>

            <div class="small text-uppercase text-white-50 fw-bold mb-2" style="letter-spacing: 0.08em; font-size: 0.72rem;">Menu Utama</div>
            <nav class="d-flex flex-column gap-1 mb-4">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i> Kelola Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i> Kelola Kategori
                </a>
            </nav>

            <div class="small text-uppercase text-white-50 fw-bold mb-2" style="letter-spacing: 0.08em; font-size: 0.72rem;">Lainnya</div>
            <nav class="d-flex flex-column gap-1 mb-4">
                <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                    <i class="bi bi-shop"></i> Lihat Website Publik
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
                <div class="small text-white-50 mb-2">Login sebagai:</div>
                <div class="fw-bold small mb-3">{{ auth()->user()->name ?? 'Admin' }}</div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-grow-1 min-vh-100 d-flex flex-column">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard Admin')</h1>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-zm-primary px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                    </a>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
