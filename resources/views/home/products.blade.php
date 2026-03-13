@extends('layouts.app')

@section('title', 'Produk - Seblak Prasmanan')

@section('content')
<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Menu Seblak Kami</h1>
                <p class="lead">Pilih seblak favorit Anda dengan berbagai level kepedasan</p>
            </div>
        </div>
    </div>
</section>

<!-- Filters -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products') }}" 
                       class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('products.category', $cat->id) }}" 
                           class="btn {{ isset($category) && $category->id == $cat->id ? 'btn-primary' : 'btn-outline-primary' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="text-muted">
                    Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk
                </span>
            </div>
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="py-5">
    <div class="container">
        @if(isset($category))
            <div class="mb-4">
                <h3>{{ $category->name }}</h3>
                <p class="text-muted">{{ $category->description }}</p>
            </div>
        @endif
        
        @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
                <div class="col-lg-4 col-md-6">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     class="card-img-top" alt="{{ $product->name }}" 
                                     style="height: 250px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x250/e74c3c/ffffff?text={{ urlencode($product->name) }}" 
                                     class="card-img-top" alt="{{ $product->name }}" 
                                     style="height: 250px; object-fit: cover;">
                            @endif
                            
                            <!-- Stock Badge -->
                            @if($product->stock <= 5)
                                <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                    Stok Terbatas
                                </span>
                            @elseif($product->stock == 0)
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                    Habis
                                </span>
                            @endif
                            
                            <!-- Category Badge -->
                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                                {{ $product->category->name }}
                            </span>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">
                                {{ Str::limit($product->description, 100) }}
                            </p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="h4 text-primary mb-0">{{ $product->formatted_price }}</span>
                                    <small class="text-muted">Stok: {{ $product->stock }}</small>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <a href="{{ route('product.detail', $product->id) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                    
                                    @auth
                                        @if(auth()->user()->role === 'customer')
                                            @if($product->stock > 0 && $product->is_available)
                                                <button class="btn btn-primary add-to-cart" 
                                                        data-product-id="{{ $product->id }}">
                                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                                </button>
                                            @else
                                                <button class="btn btn-secondary" disabled>
                                                    <i class="fas fa-times"></i> Tidak Tersedia
                                                </button>
                                            @endif
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary">
                                            <i class="fas fa-sign-in-alt"></i> Login untuk Pesan
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Produk tidak ditemukan</h4>
                <p class="text-muted">Maaf, tidak ada produk yang sesuai dengan filter yang dipilih.</p>
                <a href="{{ route('products') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Lihat Semua Produk
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Tidak Menemukan yang Anda Cari?</h2>
        <p class="lead mb-4">Hubungi kami untuk request menu khusus atau pertanyaan lainnya</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                <i class="fas fa-phone"></i> Hubungi Kami
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-lg">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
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
        const button = $(this);
        
        // Disable button temporarily
        button.prop('disabled', true);
        const originalText = button.html();
        button.html('<i class="fas fa-spinner fa-spin"></i> Menambahkan...');
        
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
                // Show success message
                const alert = $(`
                    <div class="alert alert-success alert-dismissible fade show position-fixed" 
                         style="top: 20px; right: 20px; z-index: 9999;" role="alert">
                        <i class="fas fa-check-circle"></i> ${response.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `);
                $('body').append(alert);
                
                // Auto hide after 3 seconds
                setTimeout(function() {
                    alert.fadeOut();
                }, 3000);
            } else {
                alert(response.message);
            }
        })
        .fail(function() {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        })
        .always(function() {
            // Re-enable button
            button.prop('disabled', false);
            button.html(originalText);
        });
    });
});
</script>
@endpush
