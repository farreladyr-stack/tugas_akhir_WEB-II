<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@zahranmarket - Marketplace UMKM modern yang menghadirkan produk lokal berkualitas dari pelaku UMKM Nusantara.">
    <title>@yield('title', '@zahranmarket — Marketplace UMKM Modern')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-zahranmarket.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --zm-primary: #6C4AB6;
            --zm-primary-dark: #56369B;
            --zm-primary-soft: rgba(108, 74, 182, 0.1);
            --zm-secondary: #FFFFFF;
            --zm-accent: #FF9F43;
            --zm-accent-dark: #E8892B;
            --zm-bg: #F8F9FC;
            --zm-text: #20243A;
            --zm-muted: #64748B;
            --zm-border: #E8ECF4;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--zm-bg);
            color: var(--zm-text);
            overflow-x: hidden;
        }

        /* Navbar */
        .zm-navbar {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--zm-border);
            transition: box-shadow 0.25s ease;
        }

        .zm-navbar.scrolled {
            box-shadow: 0 10px 30px rgba(32, 36, 58, 0.06);
        }

        .zm-brand {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--zm-text);
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .zm-brand span {
            color: var(--zm-primary);
        }

        .zm-nav-link {
            font-weight: 600;
            font-size: 0.94rem;
            color: var(--zm-text);
            padding: 0.55rem 0.95rem !important;
            border-radius: 50px;
            transition: all 0.2s ease;
        }

        .zm-nav-link:hover,
        .zm-nav-link.active {
            color: var(--zm-primary);
            background-color: var(--zm-primary-soft);
        }

        /* Buttons */
        .btn-zm-primary {
            background-color: var(--zm-primary);
            border-color: var(--zm-primary);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.65rem 1.5rem;
            transition: all 0.25s ease;
        }

        .btn-zm-primary:hover {
            background-color: var(--zm-primary-dark);
            border-color: var(--zm-primary-dark);
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 74, 182, 0.28);
        }

        .btn-zm-accent {
            background-color: var(--zm-accent);
            border-color: var(--zm-accent);
            color: #FFFFFF;
            font-weight: 700;
            border-radius: 50px;
            padding: 0.7rem 1.65rem;
            transition: all 0.25s ease;
        }

        .btn-zm-accent:hover {
            background-color: var(--zm-accent-dark);
            border-color: var(--zm-accent-dark);
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 159, 67, 0.32);
        }

        .btn-zm-outline {
            border: 1.5px solid var(--zm-primary);
            color: var(--zm-primary);
            background: transparent;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.6rem 1.4rem;
            transition: all 0.25s ease;
        }

        .btn-zm-outline:hover {
            background-color: var(--zm-primary);
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        /* Hero */
        .zm-hero {
            background: linear-gradient(135deg, #6C4AB6 0%, #4B2E8B 65%, #37216B 100%);
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
        }

        .zm-hero::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -100px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 159, 67, 0.28) 0%, rgba(255, 159, 67, 0) 70%);
            pointer-events: none;
        }

        /* Cards & Hover Animations */
        .zm-card {
            background: #FFFFFF;
            border: 1px solid var(--zm-border);
            border-radius: 20px;
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }

        .zm-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 36px rgba(32, 36, 58, 0.08);
            border-color: rgba(108, 74, 182, 0.25);
        }

        .zm-product-img-wrap {
            overflow: hidden;
            border-radius: 16px 16px 0 0;
            background: #F1F4F9;
            aspect-ratio: 4 / 3;
        }

        .zm-product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .zm-card:hover .zm-product-img-wrap img {
            transform: scale(1.06);
        }

        .zm-badge-category {
            background: var(--zm-primary-soft);
            color: var(--zm-primary);
            font-weight: 600;
            font-size: 0.75rem;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            display: inline-block;
        }

        .zm-price {
            color: var(--zm-primary);
            font-weight: 800;
            font-size: 1.15rem;
        }

        .zm-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--zm-primary-soft);
            color: var(--zm-primary);
            font-size: 1.45rem;
            transition: all 0.25s ease;
        }

        .zm-card:hover .zm-icon-box {
            background: var(--zm-primary);
            color: #FFFFFF;
        }

        .zm-section-title {
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--zm-text);
        }

        /* Footer */
        .zm-footer {
            background-color: #20243A;
            color: rgba(255, 255, 255, 0.82);
        }

        .zm-footer a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .zm-footer a:hover {
            color: var(--zm-accent);
        }

        .zm-social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
            transition: all 0.25s ease;
        }

        .zm-social-btn:hover {
            background: var(--zm-accent);
            color: #FFFFFF;
            transform: translateY(-3px);
        }

        /* Announcement & Floating WA */
        .zm-topbar {
            background: linear-gradient(90deg, #20243A 0%, #37216B 100%);
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.8rem;
        }

        .zm-wa-float {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #25D366;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.35);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            text-decoration: none;
        }

        .zm-wa-float:hover {
            color: #FFFFFF;
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 14px 30px rgba(37, 211, 102, 0.45);
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .zm-float-slow {
            animation: floatSlow 5s ease-in-out infinite;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Top Announcement Bar -->
    <div class="zm-topbar py-2 d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-sparkles text-warning me-1"></i>
                Selamat datang di <strong>@zahranmarket</strong> — Etalase Digital Produk UMKM Unggulan Bandar Lampung
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="https://wa.me/6281272456943" target="_blank" rel="noopener" class="text-white text-decoration-none">
                    <i class="bi bi-whatsapp text-success me-1"></i> 081272456943
                </a>
                <span class="opacity-50">|</span>
                <a href="mailto:zahran_nibras_niri_azmi@teknokrat.ac.id" class="text-white text-decoration-none">
                    <i class="bi bi-envelope me-1 text-warning"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top zm-navbar py-3" id="mainNavbar">
        <div class="container">
            <a class="zm-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo @zahranmarket" width="38" height="38">
                <div><span>@</span>zahranmarket</div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link zm-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link zm-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link zm-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link zm-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link zm-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-zm-outline d-none d-xl-inline-flex align-items-center gap-1">
                        <i class="bi bi-search"></i> Cari Produk
                    </a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-zm-primary d-inline-flex align-items-center gap-1">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" class="btn btn-sm btn-zm-primary d-inline-flex align-items-center gap-1">
                            <i class="bi bi-shield-lock"></i> Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @if (session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="zm-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <a class="d-inline-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-4 mb-3" href="{{ route('home') }}">
                        <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo @zahranmarket" width="36" height="36">
                        <span>@zahranmarket</span>
                    </a>
                    <p class="small lh-lg mb-3">
                        Marketplace UMKM modern yang menghubungkan pelaku usaha lokal dengan pembeli di seluruh Indonesia. Dukung produk karya anak bangsa dengan kualitas terbaik.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="https://wa.me/6281272456943" target="_blank" rel="noopener" class="zm-social-btn" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="zm-social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://facebook.com" target="_blank" rel="noopener" class="zm-social-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="mailto:zahran_nibras_niri_azmi@teknokrat.ac.id" class="zm-social-btn" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2 offset-lg-1">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Semua Produk</a></li>
                        <li><a href="{{ route('categories.index') }}">Kategori</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Layanan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="{{ route('products.index') }}">Katalog UMKM</a></li>
                        <li><a href="https://wa.me/6281272456943" target="_blank" rel="noopener">Order via WhatsApp</a></li>
                        <li><a href="{{ route('admin.login') }}">Portal Admin</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Hubungi Kami</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li class="d-flex gap-2"><i class="bi bi-geo-alt-fill text-warning"></i> <span>Bandar Lampung, Indonesia</span></li>
                        <li class="d-flex gap-2"><i class="bi bi-whatsapp text-warning"></i> <a href="https://wa.me/6281272456943" target="_blank" rel="noopener">081272456943</a></li>
                        <li class="d-flex gap-2"><i class="bi bi-envelope-fill text-warning"></i> <a href="mailto:zahran_nibras_niri_azmi@teknokrat.ac.id" class="text-break">zahran_nibras_niri_azmi@teknokrat.ac.id</a></li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 small text-white-50">
                <div>&copy; {{ date('Y') }} <strong class="text-white">@zahranmarket</strong>. Seluruh hak cipta dilindungi.</div>
                <div class="mt-2 mt-md-0">Dibangun dengan <i class="bi bi-heart-fill text-warning"></i> untuk UMKM Indonesia</div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281272456943?text={{ urlencode('Halo @zahranmarket, saya ingin bertanya tentang produk UMKM.') }}"
       target="_blank"
       rel="noopener"
       class="zm-wa-float"
       title="Chat Penjual via WhatsApp"
       aria-label="Chat WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('scroll', function () {
            const nav = document.getElementById('mainNavbar');
            if (nav) {
                nav.classList.toggle('scrolled', window.scrollY > 12);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
