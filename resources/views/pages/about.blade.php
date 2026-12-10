@extends('layouts.app')

@section('title', 'Tentang Kami — @zahranmarket')

@section('content')
    <section class="py-5">
        <div class="container">
            <!-- Intro Banner -->
            <div class="zm-hero rounded-4 p-4 p-lg-5 mb-5 shadow-sm">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255, 159, 67, 0.22); color: #FF9F43;">
                            Profil Usaha
                        </span>
                        <h1 class="display-6 fw-bold mb-3">Mengenal Lebih Dekat @zahranmarket</h1>
                        <p class="lead text-white-50 mb-0">
                            @zahranmarket adalah platform marketplace digital berbasis di Bandar Lampung yang hadir untuk memberdayakan pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) agar dapat memasarkan produk unggulan mereka secara lebih luas, modern, dan profesional.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <img src="{{ asset('images/logo-zahranmarket.svg') }}" alt="Logo @zahranmarket" width="120" height="120" class="bg-white rounded-4 p-3 shadow">
                    </div>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="row g-4 mb-5">
                <div class="col-lg-5">
                    <div class="card zm-card h-100 border-0 shadow-sm p-4 p-lg-5">
                        <div class="zm-icon-box mb-3"><i class="bi bi-eye-fill"></i></div>
                        <h3 class="fw-bold mb-3">Visi Kami</h3>
                        <p class="text-muted lh-lg mb-0">
                            Menjadi marketplace UMKM lokal terdepan yang mampu mengangkat kualitas produk karya anak bangsa ke panggung nasional melalui ekosistem digital yang inklusif, terpercaya, dan mudah diakses oleh siapa saja.
                        </p>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card zm-card h-100 border-0 shadow-sm p-4 p-lg-5">
                        <div class="zm-icon-box mb-3"><i class="bi bi-bullseye"></i></div>
                        <h3 class="fw-bold mb-3">Misi Kami</h3>
                        <ul class="list-unstyled d-flex flex-column gap-3 text-muted mb-0">
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-warning fs-5 flex-shrink-0"></i>
                                <span>Menyediakan etalase digital yang modern, rapi, dan responsif bagi produk-produk UMKM lokal.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-warning fs-5 flex-shrink-0"></i>
                                <span>Mempermudah komunikasi langsung antara pembeli dan pelaku UMKM melalui integrasi WhatsApp yang cepat.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-warning fs-5 flex-shrink-0"></i>
                                <span>Mendorong literasi digital serta meningkatkan daya saing produk kuliner, wastra, kopi, dan kerajinan Nusantara.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tujuan & Manfaat bagi UMKM -->
            <div class="bg-white rounded-4 p-4 p-lg-5 border shadow-sm" style="border-color: #E8ECF4 !important;">
                <div class="text-center mx-auto mb-5" style="max-width: 650px;">
                    <h2 class="zm-section-title h3">Tujuan & Manfaat @zahranmarket untuk UMKM</h2>
                    <p class="text-muted mb-0">Solusi nyata untuk membantu pelaku usaha kecil bertumbuh di era ekonomi digital.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light h-100">
                            <h5 class="fw-bold mb-2"><i class="bi bi-globe2 text-primary me-2"></i>Jangkauan Pasar Luas</h5>
                            <p class="text-muted small mb-0 lh-base">Produk UMKM tidak lagi terbatas pada pembeli di sekitar toko fisik, melainkan dapat ditemukan calon pembeli dari berbagai kota.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light h-100">
                            <h5 class="fw-bold mb-2"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Promosi Lebih Efisien</h5>
                            <p class="text-muted small mb-0 lh-base">Tampilan katalog produk yang terstruktur membantu meningkatkan kepercayaan pembeli dan mempercepat keputusan pembelian.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light h-100">
                            <h5 class="fw-bold mb-2"><i class="bi bi-people-fill text-primary me-2"></i>Penguatan Ekonomi Daerah</h5>
                            <p class="text-muted small mb-0 lh-base">Meningkatkan perputaran ekonomi lokal di Bandar Lampung dan sekitarnya dengan mendukung pengrajin serta produsen mandiri.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
