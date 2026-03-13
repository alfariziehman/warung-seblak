@extends('layouts.app')

@section('title', 'Kontak Kami - Seblak Prasmanan')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Hubungi Kami</h1>
                <p class="lead mb-4">Punya pertanyaan atau ingin memberikan saran? Jangan ragu untuk menghubungi kami. Tim kami siap membantu Anda!</p>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://via.placeholder.com/500x400/e74c3c/ffffff?text=Contact+Us" 
                     alt="Contact" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-map-marker-alt text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Alamat</h5>
                        <p class="card-text">
                            Jl. Seblak Raya No. 123<br>
                            Kelurahan Pedas<br>
                            Jakarta Selatan 12345<br>
                            Indonesia
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-phone text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Telepon</h5>
                        <p class="card-text">
                            <strong>Telepon:</strong> +62 21 1234 5678<br>
                            <strong>WhatsApp:</strong> +62 812 3456 7890<br>
                            <strong>Jam Operasional:</strong><br>
                            Senin - Minggu: 10:00 - 22:00
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-envelope text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Email & Sosial Media</h5>
                        <p class="card-text">
                            <strong>Email:</strong> info@seblakprasmanan.com<br>
                            <strong>Instagram:</strong> @seblakprasmanan<br>
                            <strong>Facebook:</strong> Seblak Prasmanan<br>
                            <strong>TikTok:</strong> @seblakprasmanan
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold">Kirim Pesan</h2>
                            <p class="text-muted">Isi form di bawah ini untuk mengirim pesan kepada kami</p>
                        </div>
                        
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" id="phone">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Subjek</label>
                                        <select class="form-control" id="subject" required>
                                            <option value="">Pilih Subjek</option>
                                            <option value="complaint">Keluhan</option>
                                            <option value="suggestion">Saran</option>
                                            <option value="order">Pertanyaan Pesanan</option>
                                            <option value="partnership">Kerjasama</option>
                                            <option value="other">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control" id="message" rows="5" 
                                          placeholder="Tulis pesan Anda di sini..." required></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Lokasi Kami</h2>
            <p class="text-muted">Temukan kami di peta dan kunjungi langsung warung kami</p>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <!-- Placeholder for Google Maps -->
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Google Maps</h5>
                                <p class="text-muted">Jl. Seblak Raya No. 123, Jakarta Selatan</p>
                                <a href="https://maps.google.com" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pertanyaan Sering Diajukan</h2>
            <p class="text-muted">Temukan jawaban untuk pertanyaan yang sering ditanyakan</p>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                Apakah bisa pesan online?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" 
                             aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, Anda bisa memesan secara online melalui website kami. Daftar terlebih dahulu, 
                                pilih menu yang diinginkan, masukkan ke keranjang, dan lakukan checkout.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                Berapa lama waktu pengiriman?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" 
                             aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Waktu pengiriman biasanya 30-45 menit tergantung lokasi dan kepadatan pesanan. 
                                Kami akan menginformasikan estimasi waktu saat konfirmasi pesanan.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                Apakah ada level kepedasan yang bisa dipilih?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" 
                             aria-labelledby="faq3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Tentu saja! Kami menyediakan berbagai level kepedasan mulai dari mild (tidak pedas), 
                                medium (sedang), spicy (pedas), hingga extra spicy (sangat pedas).
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faq4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                Bagaimana cara pembayaran?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" 
                             aria-labelledby="faq4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kami menerima pembayaran tunai, transfer bank, dan e-wallet seperti GoPay, OVO, dan DANA. 
                                Untuk pemesanan online, pembayaran dapat dilakukan saat checkout.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle contact form submission
    $('form').submit(function(e) {
        e.preventDefault();
        alert('Terima kasih! Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.');
        this.reset();
    });
});
</script>
@endpush
