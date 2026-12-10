@extends('layouts.app')

@section('title', 'Kontak Kami — @zahranmarket')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 650px;">
                <span class="zm-badge-category mb-2">Hubungi Kami</span>
                <h1 class="zm-section-title h2 mb-2">Kontak @zahranmarket</h1>
                <p class="text-muted">Punya pertanyaan seputar produk UMKM, kerja sama, atau pemesanan? Jangan ragu untuk menghubungi kami.</p>
            </div>

            <div class="row g-4">
                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="card zm-card border-0 shadow-sm p-4 p-lg-5 h-100">
                        <h4 class="fw-bold mb-4">Informasi Kontak</h4>

                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="zm-icon-box flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <div class="small text-muted fw-semibold">Email Resmi</div>
                                <a href="mailto:zahran_nibras_niri_azmi@teknokrat.ac.id" class="fw-bold text-decoration-none text-break" style="color: #20243A;">
                                    zahran_nibras_niri_azmi@teknokrat.ac.id
                                </a>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="zm-icon-box flex-shrink-0"><i class="bi bi-whatsapp"></i></div>
                            <div>
                                <div class="small text-muted fw-semibold">Nomor WhatsApp</div>
                                <a href="https://wa.me/6281272456943" target="_blank" rel="noopener" class="fw-bold text-decoration-none" style="color: #20243A;">
                                    081272456943
                                </a>
                                <div class="mt-2">
                                    <a href="https://wa.me/6281272456943?text={{ urlencode('Halo @zahranmarket, saya ingin bertanya mengenai produk UMKM.') }}" target="_blank" rel="noopener" class="btn btn-sm btn-success rounded-pill px-3">
                                        <i class="bi bi-whatsapp me-1"></i> Chat Langsung di WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="zm-icon-box flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <div class="small text-muted fw-semibold">Alamat Usaha</div>
                                <div class="fw-bold" style="color: #20243A;">Bandar Lampung</div>
                                <small class="text-muted">Provinsi Lampung, Indonesia</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="card zm-card border-0 shadow-sm p-4 p-lg-5 h-100">
                        <h4 class="fw-bold mb-1">Kirim Pesan</h4>
                        <p class="text-muted small mb-4">Isi formulir di bawah ini, pesan Anda akan langsung tersimpan untuk kami tindak lanjuti.</p>

                        <form action="{{ route('contact.send') }}" method="POST" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control rounded-3 @error('name') is-invalid @enderror" placeholder="Masukkan nama Anda" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="subject" class="form-label fw-semibold small">Subjek Pesan <span class="text-danger">*</span></label>
                                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="form-control rounded-3 @error('subject') is-invalid @enderror" placeholder="Contoh: Informasi Produk atau Kerja Sama UMKM" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="message" class="form-label fw-semibold small">Isi Pesan <span class="text-danger">*</span></label>
                                    <textarea id="message" name="message" rows="5" class="form-control rounded-3 @error('message') is-invalid @enderror" placeholder="Tuliskan pesan Anda secara lengkap..." required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn btn-zm-primary px-4">
                                        <i class="bi bi-send-fill me-2"></i>Kirim Pesan Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
