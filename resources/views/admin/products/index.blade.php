@extends('layouts.admin')

@section('title', 'Kelola Produk — Admin @zahranmarket')
@section('page_title', 'Daftar Produk UMKM')

@section('content')
    <div class="stat-card p-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2" style="max-width: 360px; width: 100%;">
                <input type="text" name="q" value="{{ $search }}" class="form-control rounded-pill" placeholder="Cari produk...">
                <button type="submit" class="btn btn-outline-secondary rounded-pill px-3"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('admin.products.create') }}" class="btn btn-zm-primary px-4">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Unggulan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="64" height="48" class="rounded-3 object-fit-cover border">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $product->name }}</div>
                                <small class="text-muted">{{ $product->slug }}</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border">{{ $product->category->name ?? '-' }}</span>
                            </td>
                            <td class="fw-bold" style="color: #6C4AB6;">{{ $product->formatted_price }}</td>
                            <td>
                                <span class="badge {{ $product->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                @if ($product->is_featured)
                                    <span class="badge rounded-pill" style="background: #FF9F43; color: #fff;">Ya</span>
                                @else
                                    <span class="badge rounded-pill bg-light text-muted">Tidak</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-pill" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini? Gambar terkait juga akan dihapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Belum ada produk yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
