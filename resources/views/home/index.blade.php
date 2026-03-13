@extends('layouts.app')

@section('title', 'Home - Seblak Prasmanan')

@section('content')
<!-- Hero Section -->
<section class="hero-section d-flex align-items-center" style="background-image: url('{{ asset('img/bg.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div style="background-color: rgba(192, 57, 43, 0.7); padding: 2rem; border-radius: 15px;">
                    <h1 class="display-4 fw-bold mb-4" style="color: #FFFACD; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">Seblak Prasmanan</h1>
                    <p class="lead mb-4" style="color: #FFFACD; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);">Nikmati kelezatan seblak dengan berbagai pilihan level pedas dan topping yang menggugah selera. Dari yang mild hingga extra pedas!</p>
                    <div>
                        <a href="{{ route('products') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-shopping-bag"></i> Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Menu Favorit</h2>
            <p class="text-muted">Pilihan seblak terpopuler yang wajib dicoba</p>
        </div>
        
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-lg-3 col-md-6">
                <div class="card product-card h-100">
                    <div class="position-relative">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x200/e74c3c/ffffff?text={{ urlencode($product->name) }}" 
                                 class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @endif
                        @if($product->stock <= 5)
                            <span class="badge bg-warning position-absolute top-0 end-0 m-2">Stok Terbatas</span>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($product->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary mb-0">{{ $product->formatted_price }}</span>
                            <div class="btn-group">
                                <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @auth
                                    @if(auth()->user()->role === 'customer')
                                        <button class="btn btn-primary btn-sm add-to-cart" data-product-id="{{ $product->id }}">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-th-large"></i> Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kategori Menu</h2>
            <p class="text-muted">Pilih kategori sesuai selera Anda</p>
        </div>
        
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('products.category', $category->id) }}" class="text-decoration-none">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3">
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                                         class="rounded-circle" width="80" height="80" style="object-fit: cover;">
                                @else
                                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 80px; height: 80px;">
                                        <i class="fas fa-utensils text-white fa-2x"></i>
                                    </div>
                                @endif
                            </div>
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text text-muted">{{ $category->description }}</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Tentang Kami</h2>
            <p class="text-muted">Warung seblak terpercaya sejak 2020</p>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/500x400/2c3e50/ffffff?text=Warung+Seblak" 
                     alt="Warung" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h3 class="fw-bold mb-4">Seblak Prasmanan</h3>
                <p class="mb-4">
                    Kami adalah warung seblak yang telah berpengalaman lebih dari 4 tahun dalam menyajikan 
                    seblak dengan cita rasa autentik dan kualitas terbaik. Dengan berbagai pilihan level pedas 
                    dan topping yang beragam, kami siap memanjakan lidah Anda.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Bahan Segar</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Harga Terjangkau</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Pelayanan Cepat</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Rasa Autentik</span>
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
    // Add to cart functionality
    $('.add-to-cart').click(function() {
        const productId = $(this).data('product-id');
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.post('{{ route("cart.add") }}', {
            product_id: productId,
            quantity: 1
        })
        .done(function(response) {
            if (response.success) {
                alert('Produk berhasil ditambahkan ke keranjang!');
            } else {
                alert(response.message);
            }
        })
        .fail(function() {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    });
});
</script>
@endpush
