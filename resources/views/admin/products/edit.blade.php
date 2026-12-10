@extends('layouts.admin')

@section('title', 'Edit Produk — Admin @zahranmarket')
@section('page_title', 'Edit Produk: ' . $product->name)

@section('content')
    <div class="stat-card p-4 p-lg-5 shadow-sm" style="max-width: 860px;">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="name" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="category_id" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select rounded-3 @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="slug" class="form-label fw-semibold small">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="form-control rounded-3 @error('slug') is-invalid @enderror">
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="price" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" class="form-control rounded-3 @error('price') is-invalid @enderror" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="stock" class="form-label fw-semibold small">Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-control rounded-3 @error('stock') is-invalid @enderror" required>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small">Deskripsi Lengkap <span class="text-danger">*</span></label>
                    <textarea id="description" name="description" rows="5" class="form-control rounded-3 @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small d-block">Gambar Saat Ini</label>
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="160" class="rounded-3 border mb-3 object-fit-cover">

                    <label for="image" class="form-label fw-semibold small d-block">Ganti Gambar (Opsional — JPG, JPEG, PNG, WEBP, maks. 2MB)</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control rounded-3 @error('image') is-invalid @enderror">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Gambar lama akan otomatis dihapus saat diganti.</div>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="is_featured">
                            Tampilkan sebagai Produk Unggulan di Beranda
                        </label>
                    </div>
                </div>

                <div class="col-12 pt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-zm-primary px-4">
                        <i class="bi bi-save me-1"></i> Perbarui Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('image')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const preview = this.closest('.col-12')?.querySelector('img');
        if (file && preview) {
            preview.src = URL.createObjectURL(file);
        }
    });
</script>
@endpush
