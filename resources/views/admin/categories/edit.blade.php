@extends('layouts.admin')

@section('title', 'Edit Kategori — Admin @zahranmarket')
@section('page_title', 'Edit Kategori: ' . $category->name)

@section('content')
    <div class="stat-card p-4 p-lg-5 shadow-sm" style="max-width: 720px;">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="slug" class="form-label fw-semibold small">Slug URL</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" class="form-control rounded-3 @error('slug') is-invalid @enderror">
                    @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="icon" class="form-label fw-semibold small">Class Ikon Bootstrap Icons</label>
                    <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}" class="form-control rounded-3 @error('icon') is-invalid @enderror">
                    @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small">Deskripsi Kategori</label>
                    <textarea id="description" name="description" rows="4" class="form-control rounded-3 @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12 pt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-zm-primary px-4">
                        <i class="bi bi-save me-1"></i> Perbarui Kategori
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
@endsection
