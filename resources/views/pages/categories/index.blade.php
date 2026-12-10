@extends('layouts.app')

@section('title', 'Kategori Produk — @zahranmarket')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 650px;">
                <span class="zm-badge-category mb-2">Jelajahi Kategori</span>
                <h1 class="zm-section-title h2 mb-2">Kategori Produk UMKM</h1>
                <p class="text-muted">Pilih kategori untuk menemukan produk lokal unggulan sesuai minat dan kebutuhan Anda.</p>
            </div>

            <div class="row g-4">
                @forelse ($categories as $category)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                            <div class="card zm-card h-100 border-0 shadow-sm p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="zm-icon-box flex-shrink-0">
                                        <i class="bi {{ $category->icon ?: 'bi-tag-fill' }}"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1" style="color: #20243A;">{{ $category->name }}</h5>
                                        <span class="badge rounded-pill mb-2" style="background: rgba(255, 159, 67, 0.16); color: #D97706;">
                                            {{ $category->products_count }} Produk Tersedia
                                        </span>
                                        <p class="text-muted small mb-0 lh-base">
                                            {{ $category->description ?: 'Kumpulan produk UMKM pilihan dalam kategori ' . $category->name . '.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 p-5 text-center border">
                            <p class="text-muted mb-0">Belum ada kategori yang tersedia.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
