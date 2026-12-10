@extends('layouts.app')

@section('title', 'Katalog Produk UMKM — @zahranmarket')

@section('content')
    <section class="py-5">
        <div class="container">
            <!-- Header & Search Bar -->
            <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4" style="border-color: #E8ECF4 !important;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <span class="zm-badge-category mb-2">Katalog Lengkap</span>
                        <h1 class="zm-section-title h2 mb-2">Produk UMKM @zahranmarket</h1>
                        <p class="text-muted mb-0">Temukan berbagai produk unggulan buatan pelaku UMKM lokal sesuai kebutuhan Anda.</p>
                    </div>
                    <div class="col-lg-6">
                        <form action="{{ route('products.index') }}" method="GET" class="row g-2">
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" name="q" value="{{ $search }}" class="form-control bg-light border-start-0 rounded-end-pill" placeholder="Cari nama produk...">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <select name="category" class="form-select bg-light rounded-pill">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ $categorySlug === $cat->slug ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-2 d-grid">
                                <button type="submit" class="btn btn-zm-primary px-3">Cari</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Category Filter Pills -->
                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('products.index', $search ? ['q' => $search] : []) }}"
                       class="btn btn-sm rounded-pill px-3 {{ $categorySlug === '' ? 'btn-zm-primary' : 'btn-light text-dark' }}">
                        Semua
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('products.index', array_filter(['category' => $cat->slug, 'q' => $search])) }}"
                           class="btn btn-sm rounded-pill px-3 {{ $categorySlug === $cat->slug ? 'btn-zm-primary' : 'btn-light text-dark' }}">
                            <i class="bi {{ $cat->icon ?: 'bi-tag' }} me-1"></i>{{ $cat->name }} ({{ $cat->products_count }})
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Active Filter Info -->
            @if ($search !== '' || $activeCategory)
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <div class="small text-muted">
                        Menampilkan {{ $products->total() }} produk
                        @if ($search !== '') untuk pencarian "<strong>{{ $search }}</strong>"@endif
                        @if ($activeCategory) pada kategori <strong>{{ $activeCategory->name }}</strong>@endif
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-x-circle me-1"></i> Reset Filter
                    </a>
                </div>
            @endif

            <!-- Products Grid -->
            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-sm-6 col-lg-4">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 p-5 text-center border shadow-sm">
                            <i class="bi bi-box-seam display-4 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold">Produk tidak ditemukan</h5>
                            <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-zm-primary">Lihat Semua Produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
@endsection
