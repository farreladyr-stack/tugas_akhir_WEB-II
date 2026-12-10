@extends('layouts.app')

@section('title', $product->name . ' — @zahranmarket')

@section('content')
    <section class="py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Produk</a></li>
                    @if ($product->category)
                        <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category->slug) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>

            <!-- Product Detail Card -->
            <div class="bg-white rounded-4 p-4 p-lg-5 shadow-sm border mb-5" style="border-color: #E8ECF4 !important;">
                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-lg-6">
                        <div class="rounded-4 overflow-hidden border bg-light" style="aspect-ratio: 4/3;">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            @if ($product->category)
                                <a href="{{ route('categories.show', $product->category->slug) }}" class="zm-badge-category text-decoration-none">
                                    <i class="bi {{ $product->category->icon ?: 'bi-tag-fill' }} me-1"></i>{{ $product->category->name }}
                                </a>
                            @endif
                            @if ($product->is_featured)
                                <span class="badge rounded-pill px-3 py-2" style="background-color: #FF9F43; color: #fff;">
                                    <i class="bi bi-star-fill me-1"></i> Produk Unggulan
                                </span>
                            @endif
                        </div>

                        <h1 class="h2 fw-bold mb-3" style="color: #20243A;">{{ $product->name }}</h1>

                        <div class="display-6 fw-bold mb-4" style="color: #6C4AB6;">
                            {{ $product->formatted_price }}
                        </div>

                        <div class="d-flex align-items-center gap-3 p-3 rounded-4 bg-light mb-4">
                            <div>
                                <div class="small text-muted">Ketersediaan Stok</div>
                                @if ($product->stock > 0)
                                    <div class="fw-bold text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i> Tersedia ({{ $product->stock }} unit)
                                    </div>
                                @else
                                    <div class="fw-bold text-danger">
                                        <i class="bi bi-x-circle-fill me-1"></i> Stok Habis
                                    </div>
                                @endif
                            </div>
                            <div class="vr mx-2"></div>
                            <div>
                                <div class="small text-muted">Lokasi Penjual</div>
                                <div class="fw-bold"><i class="bi bi-geo-alt-fill text-warning me-1"></i> Bandar Lampung</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2">Deskripsi Lengkap</h6>
                            <div class="text-muted lh-lg" style="white-space: pre-line;">{{ $product->description }}</div>
                        </div>

                        @php
                            $waText = urlencode("Halo @zahranmarket, saya tertarik untuk memesan produk: {$product->name} ({$product->formatted_price}). Apakah stoknya masih tersedia?");
                        @endphp

                        <div class="d-flex flex-wrap gap-3 pt-2">
                            <a href="https://wa.me/6281272456943?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-success btn-lg rounded-pill px-4 fw-semibold">
                                <i class="bi bi-whatsapp me-2"></i>Hubungi Penjual via WhatsApp
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-zm-outline btn-lg px-4">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if ($relatedProducts->isNotEmpty())
                <div>
                    <h3 class="zm-section-title h4 mb-4">Produk Terkait Lainnya</h3>
                    <div class="row g-4">
                        @foreach ($relatedProducts as $related)
                            <div class="col-sm-6 col-lg-3">
                                <x-product-card :product="$related" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
