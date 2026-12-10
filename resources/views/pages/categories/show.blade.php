@extends('layouts.app')

@section('title', $category->name . ' — @zahranmarket')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4" style="border-color: #E8ECF4 !important;">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="zm-icon-box flex-shrink-0" style="width: 64px; height: 64px; font-size: 1.7rem;">
                            <i class="bi {{ $category->icon ?: 'bi-tag-fill' }}"></i>
                        </div>
                        <div>
                            <span class="zm-badge-category mb-1">Kategori Produk</span>
                            <h1 class="zm-section-title h2 mb-1">{{ $category->name }}</h1>
                            <p class="text-muted mb-0">{{ $category->description }}</p>
                        </div>
                    </div>
                    <a href="{{ route('categories.index') }}" class="btn btn-zm-outline flex-shrink-0">
                        <i class="bi bi-grid me-1"></i> Semua Kategori
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-sm-6 col-lg-4">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 p-5 text-center border shadow-sm">
                            <i class="bi bi-inbox display-4 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold">Belum ada produk pada kategori ini</h5>
                            <p class="text-muted mb-3">Silakan jelajahi kategori lainnya di @zahranmarket.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-zm-primary">Lihat Semua Produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
@endsection
