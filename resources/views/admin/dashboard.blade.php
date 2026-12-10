@extends('layouts.admin')

@section('title', 'Dashboard Admin — @zahranmarket')
@section('page_title', 'Dashboard Statistik')

@section('content')
    <!-- Welcome Banner -->
    <div class="rounded-4 p-4 mb-4 text-white shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="background: linear-gradient(135deg, #6C4AB6 0%, #4B2E8B 100%);">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background: rgba(255, 159, 67, 0.25); color: #FF9F43;">Panel Pengelola UMKM</span>
            <h4 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h4>
            <p class="small text-white-50 mb-0">Kelola produk, kategori, dan stok toko @zahranmarket dengan mudah dan terstruktur.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-sm rounded-pill px-3 fw-semibold" style="background: #FF9F43; color: #fff;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">
                <i class="bi bi-tag me-1"></i> Tambah Kategori
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Total Produk</div>
                        <div class="display-6 fw-bold mt-1" style="color: #6C4AB6;">{{ $totalProducts }}</div>
                    </div>
                    <div class="rounded-4 p-3" style="background: rgba(108, 74, 182, 0.1); color: #6C4AB6;">
                        <i class="bi bi-box-seam-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Total Kategori</div>
                        <div class="display-6 fw-bold mt-1" style="color: #FF9F43;">{{ $totalCategories }}</div>
                    </div>
                    <div class="rounded-4 p-3" style="background: rgba(255, 159, 67, 0.14); color: #FF9F43;">
                        <i class="bi bi-tags-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Total Stok Unit</div>
                        <div class="display-6 fw-bold mt-1 text-success">{{ $totalStock }}</div>
                    </div>
                    <div class="rounded-4 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-stack fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-semibold">Pesan Kontak</div>
                        <div class="display-6 fw-bold mt-1 text-primary">{{ $totalMessages }}</div>
                    </div>
                    <div class="rounded-4 p-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-envelope-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Products -->
        <div class="col-lg-8">
            <div class="stat-card p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Produk Terbaru</h5>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentProducts as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="44" height="34" class="rounded-2 object-fit-cover">
                                            <span class="fw-semibold small">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $product->category->name ?? '-' }}</span></td>
                                    <td class="fw-bold small" style="color: #6C4AB6;">{{ $product->formatted_price }}</td>
                                    <td class="small">{{ $product->stock }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Category Summary -->
        <div class="col-lg-4">
            <div class="stat-card p-4 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Kategori Populer</h5>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Kelola</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($categories as $cat)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold">
                                <i class="bi {{ $cat->icon ?: 'bi-tag' }} me-2 text-primary"></i>{{ $cat->name }}
                            </span>
                            <span class="badge rounded-pill" style="background: rgba(108, 74, 182, 0.12); color: #6C4AB6;">
                                {{ $cat->products_count }}
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted small">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
