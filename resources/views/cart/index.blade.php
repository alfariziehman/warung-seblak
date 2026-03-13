@extends('layouts.app')

@section('title', 'Keranjang Belanja - Seblak Prasmanan')

@section('content')
<!-- Page Header -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-shopping-cart"></i> Keranjang Belanja
                </h1>
                <p class="lead">Review pesanan Anda sebelum checkout</p>
            </div>
        </div>
    </div>
</section>

<!-- Cart Content -->
<section class="py-5">
    <div class="container">
        @if($cartItems->count() > 0)
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-list"></i> Item Pesanan ({{ $cartItems->count() }} item)
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @foreach($cartItems as $item)
                            <div class="border-bottom p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="img-fluid rounded" style="height: 80px; object-fit: cover;">
                                        @else
                                            <img src="https://via.placeholder.com/80x80/e74c3c/ffffff?text=P" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="img-fluid rounded">
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <small class="text-muted">{{ $item->product->category->name }}</small>
                                        <p class="text-primary fw-bold mb-0">{{ $item->product->formatted_price }}</p>
                                        @if($item->notes)
                                            <small class="text-muted d-block">
                                                <i class="fas fa-sticky-note"></i> {{ $item->notes }}
                                            </small>
                                        @endif
                                    </div>
                                    <div class="col-md-3">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <div class="input-group">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                        onclick="decreaseQuantity({{ $item->id }})">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" 
                                                       class="form-control text-center" 
                                                       value="{{ $item->quantity }}" 
                                                       min="1" max="{{ $item->product->stock }}"
                                                       id="quantity-{{ $item->id }}"
                                                       onchange="updateQuantity({{ $item->id }})">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                        onclick="increaseQuantity({{ $item->id }})">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                            <small class="text-muted">Max: {{ $item->product->stock }}</small>
                                        </form>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <p class="fw-bold mb-2">{{ $item->formatted_subtotal }}</p>
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Hapus item ini dari keranjang?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Continue Shopping -->
                    <div class="mt-3">
                        <a href="{{ route('products') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt"></i> Ringkasan Pesanan
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal ({{ $cartItems->count() }} item):</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkos Kirim:</span>
                                <span class="text-success">Gratis</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                            </div>
                            
                            <!-- Checkout Form -->
                            <form action="{{ route('cart.checkout') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Metode Pembayaran</label>
                                    <select name="payment_method" id="payment_method" class="form-select" required>
                                        <option value="">Pilih Metode Pembayaran</option>
                                        <option value="cash">Tunai</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="e_wallet">E-Wallet (GoPay, OVO, DANA)</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan Pesanan (Opsional)</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="3" 
                                              placeholder="Contoh: Level pedas sedang, tanpa cabe rawit"></textarea>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-credit-card"></i> Checkout Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Promo Info -->
                    <div class="card shadow-sm mt-3">
                        <div class="card-body text-center">
                            <i class="fas fa-gift text-primary fa-2x mb-2"></i>
                            <h6>Promo Hari Ini!</h6>
                            <p class="text-muted small mb-0">
                                Gratis ongkir untuk pembelian minimal Rp 50.000
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3 class="text-muted mb-3">Keranjang Anda Kosong</h3>
                <p class="text-muted mb-4">Belum ada item dalam keranjang belanja Anda. Yuk, mulai pilih seblak favorit!</p>
                <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Recommended Products -->
@if($cartItems->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="text-center mb-5">Mungkin Anda Juga Suka</h3>
        <div class="row g-4">
            <!-- This would be populated with recommended products -->
            <div class="col-12 text-center">
                <p class="text-muted">Fitur rekomendasi produk akan segera hadir!</p>
            </div>
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
function increaseQuantity(itemId) {
    const input = document.getElementById('quantity-' + itemId);
    const max = parseInt(input.getAttribute('max'));
    const current = parseInt(input.value);
    
    if (current < max) {
        input.value = current + 1;
        updateQuantity(itemId);
    }
}

function decreaseQuantity(itemId) {
    const input = document.getElementById('quantity-' + itemId);
    const current = parseInt(input.value);
    
    if (current > 1) {
        input.value = current - 1;
        updateQuantity(itemId);
    }
}

function updateQuantity(itemId) {
    const form = document.getElementById('quantity-' + itemId).closest('form');
    
    // Add loading state
    const input = document.getElementById('quantity-' + itemId);
    input.disabled = true;
    
    // Submit form
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (response.ok) {
            location.reload();
        } else {
            alert('Terjadi kesalahan saat mengupdate quantity');
            input.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengupdate quantity');
        input.disabled = false;
    });
}

// Form validation
document.querySelector('form[action="{{ route('cart.checkout') }}"]').addEventListener('submit', function(e) {
    const paymentMethod = document.getElementById('payment_method').value;
    
    if (!paymentMethod) {
        e.preventDefault();
        alert('Silakan pilih metode pembayaran terlebih dahulu');
        return false;
    }
    
    return confirm('Apakah Anda yakin ingin melanjutkan checkout?');
});
</script>
@endpush
