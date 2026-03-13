@extends('layouts.app')

@section('title', 'Tentang Kami - Seblak Prasmanan')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Tentang Seblak Prasmanan</h1>
                <p class="lead mb-4">Warung seblak terpercaya yang telah melayani ribuan pelanggan dengan cita rasa autentik dan kualitas terbaik sejak 2020.</p>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://via.placeholder.com/500x400/e74c3c/ffffff?text=Warung+Seblak" 
                     alt="Warung Seblak" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="fw-bold mb-4">Cerita Kami</h2>
                <p class="lead mb-4">
                    Seblak Prasmanan dimulai dari kecintaan kami terhadap kuliner tradisional Indonesia, 
                    khususnya seblak yang memiliki cita rasa unik dan menggugah selera. Berawal dari warung kecil 
                    di pinggir jalan, kini kami telah berkembang menjadi salah satu destinasi kuliner favorit 
                    untuk pecinta makanan pedas.
                </p>
                <p class="mb-4">
                    Dengan komitmen untuk selalu menggunakan bahan-bahan segar dan berkualitas, kami menyajikan 
                    berbagai varian seblak dengan level kepedasan yang dapat disesuaikan dengan selera Anda. 
                    Dari yang mild untuk pemula hingga extra pedas untuk yang sudah terbiasa.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Nilai-Nilai Kami</h2>
            <p class="text-muted">Prinsip yang kami pegang dalam melayani pelanggan</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-leaf text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Bahan Segar</h5>
                        <p class="card-text">Kami selalu menggunakan bahan-bahan segar dan berkualitas tinggi untuk setiap hidangan.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-heart text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Dibuat dengan Cinta</h5>
                        <p class="card-text">Setiap hidangan dibuat dengan penuh perhatian dan cinta untuk memberikan yang terbaik.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-clock text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Pelayanan Cepat</h5>
                        <p class="card-text">Kami berkomitmen memberikan pelayanan yang cepat tanpa mengurangi kualitas.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-dollar-sign text-white fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="card-title">Harga Terjangkau</h5>
                        <p class="card-text">Kualitas premium dengan harga yang terjangkau untuk semua kalangan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Tim Kami</h2>
            <p class="text-muted">Orang-orang hebat di balik kelezatan seblak kami</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150x150/2c3e50/ffffff?text=Chef" 
                             alt="Chef" class="rounded-circle mb-3" width="100" height="100">
                        <h5 class="card-title">Budi Santoso</h5>
                        <p class="text-muted">Head Chef</p>
                        <p class="card-text">Berpengalaman lebih dari 10 tahun dalam dunia kuliner, khususnya makanan tradisional Indonesia.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150x150/e74c3c/ffffff?text=Manager" 
                             alt="Manager" class="rounded-circle mb-3" width="100" height="100">
                        <h5 class="card-title">Siti Nurhaliza</h5>
                        <p class="text-muted">Restaurant Manager</p>
                        <p class="card-text">Memastikan setiap pelanggan mendapat pelayanan terbaik dan pengalaman yang tak terlupakan.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150x150/27ae60/ffffff?text=Owner" 
                             alt="Owner" class="rounded-circle mb-3" width="100" height="100">
                        <h5 class="card-title">Ahmad Rizki</h5>
                        <p class="text-muted">Owner & Founder</p>
                        <p class="card-text">Pendiri Seblak Prasmanan yang memiliki visi untuk melestarikan cita rasa seblak autentik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <h2 class="display-4 fw-bold">4+</h2>
                <p class="lead">Tahun Berpengalaman</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h2 class="display-4 fw-bold">10K+</h2>
                <p class="lead">Pelanggan Puas</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h2 class="display-4 fw-bold">50+</h2>
                <p class="lead">Varian Menu</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h2 class="display-4 fw-bold">24/7</h2>
                <p class="lead">Pelayanan Online</p>
            </div>
        </div>
    </div>
</section>
@endsection
