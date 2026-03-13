@extends('layouts.cashier')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Point of Sale (POS)</h1>
        <span class="badge bg-success p-2">Kasir: {{ auth()->user()->name }}</span>
    </div>

    <div class="row">
        <!-- Product Selection -->
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pilih Produk</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($products as $product)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 product-item" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" style="cursor: pointer;">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 100px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 100px;">
                                        <i class="fas fa-image fa-2x text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="card-body text-center p-2">
                                    <h6 class="card-title small fw-bold">{{ $product->name }}</h6>
                                    <p class="card-text small text-primary">{{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart & Checkout -->
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Keranjang</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('cashier.transactions.store') }}" method="POST" id="transaction-form">
                        @csrf
                        <div class="table-responsive">
                            <table class="table" id="cart-table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Cart items will be appended here by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <h4>Total: <span id="total-amount" class="text-primary">Rp 0</span></h4>
                        <input type="hidden" name="total_amount" id="total_amount_input" value="0">

                        <div class="mt-3">
                            <label for="customer_id" class="form-label">Pelanggan (Opsional)</label>
                            <select name="customer_id" id="customer_id" class="form-control">
                                <option value="">Pilih Pelanggan Terdaftar</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="e_wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg">Proses Transaksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = {};

function updateCart() {
    const cartTableBody = document.querySelector('#cart-table tbody');
    const totalAmountEl = document.getElementById('total-amount');
    const totalAmountInput = document.getElementById('total_amount_input');
    let total = 0;

    cartTableBody.innerHTML = '';

    for (const id in cart) {
        const item = cart[id];
        const subtotal = item.price * item.quantity;
        total += subtotal;

        const row = `
            <tr data-id="${id}">
                <td>${item.name}<input type="hidden" name="items[${id}][product_id]" value="${id}"></td>
                <td>
                    <input type="number" name="items[${id}][quantity]" value="${item.quantity}" class="form-control form-control-sm quantity-input" min="1" style="width: 60px;">
                </td>
                <td>${subtotal.toLocaleString('id-ID')}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item"><i class="fas fa-times"></i></button>
                </td>
            </tr>
        `;
        cartTableBody.insertAdjacentHTML('beforeend', row);
    }

    totalAmountEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    totalAmountInput.value = total;
}

document.querySelectorAll('.product-item').forEach(item => {
    item.addEventListener('click', () => {
        const id = item.dataset.id;
        const name = item.dataset.name;
        const price = parseFloat(item.dataset.price);

        if (cart[id]) {
            cart[id].quantity++;
        } else {
            cart[id] = { name, price, quantity: 1 };
        }
        updateCart();
    });
});

document.querySelector('#cart-table').addEventListener('change', e => {
    if (e.target.classList.contains('quantity-input')) {
        const id = e.target.closest('tr').dataset.id;
        const newQuantity = parseInt(e.target.value);
        if (newQuantity > 0) {
            cart[id].quantity = newQuantity;
        } else {
            delete cart[id];
        }
        updateCart();
    }
});

document.querySelector('#cart-table').addEventListener('click', e => {
    if (e.target.closest('.remove-item')) {
        const id = e.target.closest('tr').dataset.id;
        delete cart[id];
        updateCart();
    }
});

document.getElementById('transaction-form').addEventListener('submit', function(e) {
    if (Object.keys(cart).length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong. Silakan pilih produk terlebih dahulu.');
    }
});
</script>
@endpush
