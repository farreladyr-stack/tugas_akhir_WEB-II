@extends('layouts.app')

@section('title', '@zahranmarket — Marketplace UMKM Modern & Terpercaya')

@section('content')
    <!-- Hero Section -->
    <section class="zm-hero py-5 py-lg-6">
        <div class="container py-lg-4 position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background: rgba(255, 159, 67, 0.2); color: #FF9F43; border: 1px solid rgba(255, 159, 67, 0.4);">
                        <i class="bi bi-stars me-1"></i> Marketplace UMKM Lokal Berkualitas
                    </span>
                    <h1 class="display-5 fw-bold lh-sm mb-3">
                        Temukan Produk UMKM Terbaik Indonesia di <span style="color: #FF9F43;">@zahranmarket</span>
                    </h1>
                    <p class="lead text-white-50 mb-4 lh-base" style="max-width: 600px;">
                        @zahranmarket adalah platform marketplace modern yang memasarkan beragam karya unggulan pelaku UMKM—mulai dari kuliner khas, kopi Nusantara, wastra, hingga kerajinan tangan autentik langsung dari pengrajin lokal.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="btn btn-zm-accent btn-lg px-4">
                            <i class="bi bi-bag-check-fill me-2"></i>Jelajahi Produk
                        </a>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                            Lihat Kategori
                        </a>
                    </div>

                    <div class="row g-3 mt-4 pt-2">
                        <div class="col-4 col-sm-auto me-sm-4">
                            <div class="fs-4 fw-bold text-white">100%</div>
                            <div class="small text-white-50">Produk UMKM Lokal</div>
                        </div>
                        <div class="col-4 col-sm-auto me-sm-4">
                            <div class="fs-4 fw-bold text-white">Langsung</div>
                            <div class="small text-white-50">Terhubung ke Penjual</div>
                        </div>
                        <div class="col-4 col-sm-auto">
                            <div class="fs-4 fw-bold text-white">Terpilih</div>
                            <div class="small text-white-50">Kualitas Terjaga</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="position-relative">
                        <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-3 p-md-4 backdrop-blur shadow-lg zm-float-slow">
                            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo" width="32" height="32" class="bg-white rounded-3 p-1">
                                    <span class="fw-bold text-white small">Etalase Pilihan Hari Ini</span>
                                </div>
                                <span class="badge rounded-pill" style="background: #FF9F43; color: #fff;">
                                    <i class="bi bi-star-fill me-1"></i> 4.9/5
                                </span>
                            </div>

                            <div class="row g-2">
                                @forelse ($featuredProducts->take(2) as $heroProd)
                                    <div class="col-6">
                                        <a href="{{ route('products.show', $heroProd->slug) }}" class="text-decoration-none">
                                            <div class="bg-white rounded-4 p-2 h-100 shadow-sm">
                                                <div class="rounded-3 overflow-hidden mb-2" style="aspect-ratio: 4/3; background: #F1F4F9;">
                                                    <img src="{{ $heroProd->image_url }}" alt="{{ $heroProd->name }}" class="w-100 h-100 object-fit-cover">
                                                </div>
                                                <div class="px-1 pb-1">
                                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.82rem;">{{ $heroProd->name }}</div>
                                                    <div class="fw-extrabold" style="color: #6C4AB6; font-size: 0.85rem;">{{ $heroProd->formatted_price }}</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="bg-white rounded-4 p-4 text-dark text-center">
                                            <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo" width="52" height="52" class="mb-2">
                                            <h6 class="fw-bold mb-1">@zahranmarket</h6>
                                            <small class="text-muted">Etalase UMKM Modern Bandar Lampung</small>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <div class="bg-white rounded-4 p-3 mt-3 text-dark d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold small">Belanja Langsung dari UMKM</div>
                                    <div class="text-muted" style="font-size: 0.76rem;">Order cepat via WhatsApp • Bandar Lampung</div>
                                </div>
                                <a href="{{ route('products.index') }}" class="btn btn-sm btn-zm-primary px-3">
                                    Katalog <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Produk -->
    <section class="py-5">
        <div class="container py-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
                <div>
                    <span class="text-uppercase fw-bold small" style="color: #6C4AB6; letter-spacing: 0.08em;">Eksplorasi</span>
                    <h2 class="zm-section-title mb-0 mt-1">Kategori Produk UMKM</h2>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-zm-outline">
                    Semua Kategori <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3 g-md-4">
                @forelse ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                            <div class="card zm-card h-100 border-0 shadow-sm text-center p-3 p-md-4">
                                <div class="zm-icon-box mx-auto mb-3">
                                    <i class="bi {{ $category->icon ?: 'bi-tag-fill' }}"></i>
                                </div>
                                <h6 class="fw-bold mb-1" style="color: #20243A;">{{ $category->name }}</h6>
                                <small class="text-muted">{{ $category->products_count }} Produk</small>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center py-4">Belum ada kategori tersedia.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section class="py-5 bg-white border-top border-bottom" style="border-color: #E8ECF4 !important;">
        <div class="container py-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
                <div>
                    <span class="text-uppercase fw-bold small" style="color: #FF9F43; letter-spacing: 0.08em;">Pilihan Editor</span>
                    <h2 class="zm-section-title mb-0 mt-1">Produk Unggulan</h2>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-zm-outline">
                    Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($featuredProducts as $product)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center py-4">Belum ada produk unggulan.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Produk Terbaru -->
    <section class="py-5">
        <div class="container py-2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
                <div>
                    <span class="text-uppercase fw-bold small" style="color: #6C4AB6; letter-spacing: 0.08em;">Katalog Segar</span>
                    <h2 class="zm-section-title mb-0 mt-1">Produk Terbaru</h2>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-zm-primary">
                    Jelajahi Katalog <i class="bi bi-grid ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($latestProducts as $product)
                    <div class="col-sm-6 col-lg-3">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center py-4">Belum ada produk yang tersedia.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Keunggulan Berbelanja di @zahranmarket -->
    <section class="py-5 bg-white border-top" style="border-color: #E8ECF4 !important;">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width: 650px;">
                <span class="text-uppercase fw-bold small" style="color: #6C4AB6; letter-spacing: 0.08em;">Mengapa Memilih Kami</span>
                <h2 class="zm-section-title mt-1">Keunggulan Berbelanja di @zahranmarket</h2>
                <p class="text-muted">Kami berkomitmen menghadirkan pengalaman belanja produk UMKM yang aman, mudah, dan berdampak langsung bagi pelaku usaha lokal.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card zm-card h-100 border-0 shadow-sm p-4">
                        <div class="zm-icon-box mb-3"><i class="bi bi-patch-check-fill"></i></div>
                        <h5 class="fw-bold">Produk UMKM Terkurasi</h5>
                        <p class="text-muted small mb-0 lh-base">Setiap produk berasal langsung dari pelaku UMKM terpercaya dengan kualitas dan pengemasan yang terjaga.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card zm-card h-100 border-0 shadow-sm p-4">
                        <div class="zm-icon-box mb-3"><i class="bi bi-whatsapp"></i></div>
                        <h5 class="fw-bold">Komunikasi Cepat via WA</h5>
                        <p class="text-muted small mb-0 lh-base">Tanya stok, konsultasi pesanan, hingga transaksi langsung terhubung ke penjual melalui WhatsApp.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card zm-card h-100 border-0 shadow-sm p-4">
                        <div class="zm-icon-box mb-3"><i class="bi bi-tags-fill"></i></div>
                        <h5 class="fw-bold">Harga Bersahabat</h5>
                        <p class="text-muted small mb-0 lh-base">Harga jujur langsung dari tangan pertama pelaku usaha tanpa perantara yang memberatkan pembeli.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card zm-card h-100 border-0 shadow-sm p-4">
                        <div class="zm-icon-box mb-3"><i class="bi bi-heart-fill"></i></div>
                        <h5 class="fw-bold">Dukung Ekonomi Lokal</h5>
                        <p class="text-muted small mb-0 lh-base">Setiap pembelian Anda turut membantu UMKM berkembang, menciptakan lapangan kerja, dan memajukan produk negeri.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="py-5">
        <div class="container">
            <div class="zm-hero rounded-4 p-4 p-lg-5 shadow-sm">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="h3 fw-bold mb-2">Ingin Memesan atau Bertanya Seputar Produk UMKM?</h2>
                        <p class="text-white-50 mb-0">Hubungi tim @zahranmarket langsung melalui WhatsApp atau kirim pesan melalui halaman kontak kami.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="https://wa.me/6281272456943" target="_blank" rel="noopener" class="btn btn-zm-accent">
                            <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light rounded-pill px-4 fw-semibold">
                            Kontak Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
