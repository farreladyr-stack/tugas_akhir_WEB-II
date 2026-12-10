@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin @zahranmarket')
@section('page_title', 'Manajemen Kategori Produk')

@section('content')
    <div class="stat-card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted small mb-0">Kelola kategori produk UMKM yang tampil di halaman publik.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-zm-primary px-4">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Ikon</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light text-primary" style="width: 40px; height: 40px;">
                                    <i class="bi {{ $category->icon ?: 'bi-tag-fill' }}"></i>
                                </span>
                            </td>
                            <td class="fw-bold">{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>
                                <span class="badge rounded-pill" style="background: rgba(108, 74, 182, 0.12); color: #6C4AB6;">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>
                            <td class="small text-muted">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">Belum ada kategori tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
