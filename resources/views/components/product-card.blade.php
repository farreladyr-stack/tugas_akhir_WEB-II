@props(['product'])

<div class="card zm-card h-100 border-0 shadow-sm overflow-hidden">
    <div class="zm-product-img-wrap position-relative">
        <a href="{{ route('products.show', $product->slug) }}" class="d-block w-100 h-100">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        @if ($product->is_featured)
            <span class="position-absolute top-0 start-0 m-3 badge rounded-pill px-3 py-2 shadow-sm" style="background-color: #FF9F43; color: #FFFFFF; font-weight: 700; font-size: 0.72rem;">
                <i class="bi bi-star-fill me-1"></i> Unggulan
            </span>
        @endif
        <span class="position-absolute bottom-0 end-0 m-3 badge rounded-pill px-2 py-1 bg-white bg-opacity-90 text-dark shadow-sm" style="font-size: 0.72rem; font-weight: 600;">
            <i class="bi bi-box-seam me-1 text-primary"></i>Stok {{ $product->stock }}
        </span>
    </div>
    <div class="card-body d-flex flex-column p-4">
        <div class="mb-2">
            <span class="zm-badge-category">{{ $product->category->name ?? 'UMKM' }}</span>
        </div>

        <h5 class="card-title fw-bold mb-2" style="font-size: 1.02rem; line-height: 1.4; min-height: 2.8em;">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none" style="color: #20243A;">
                {{ $product->name }}
            </a>
        </h5>

        <p class="card-text text-muted small mb-3 flex-grow-1" style="line-height: 1.55;">
            {{ \Illuminate\Support\Str::limit(strip_tags($product->description), 82) }}
        </p>

        <div class="d-flex justify-content-between align-items-center gap-2 pt-3 border-top border-light-subtle mt-auto">
            <div class="zm-price text-nowrap" style="font-size: 1.05rem;">{{ $product->formatted_price }}</div>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-zm-primary px-3 py-2 text-nowrap" style="font-size: 0.82rem;">
                Detail <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
