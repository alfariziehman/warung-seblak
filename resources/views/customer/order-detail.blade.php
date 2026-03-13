@extends('layouts.customer')

@section('title', 'Detail Pesanan - ' . $order->transaction_code)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pesanan</h1>
        <a href="{{ route('customer.orders') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Riwayat Pesanan
        </a>
    </div>

    <div class="row">
        <!-- Order Details -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kode Pesanan: {{ $order->transaction_code }}</h6>
                </div>
                <div class="card-body">
                    <h5>Item yang Dipesan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->transactionItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total Pesanan</strong></td>
                                    <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @if($order->notes)
                        <div class="mt-3">
                            <strong>Catatan Anda:</strong>
                            <p class="text-muted fst-italic">"{{ $order->notes }}"</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Status & Info -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pesanan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Status:</strong>
                        @if($order->status === 'completed')
                            <span class="badge badge-success fs-6">Selesai</span>
                        @elseif($order->status === 'pending')
                            <span class="badge badge-warning fs-6">Pending</span>
                        @elseif($order->status === 'processing')
                            <span class="badge badge-info fs-6">Diproses</span>
                        @else
                            <span class="badge badge-danger fs-6">Dibatalkan</span>
                        @endif
                    </div>
                    <p><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d F Y, H:i') }}</p>
                    <p><strong>Metode Pembayaran:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    <p><strong>Kasir:</strong> {{ $order->cashier->name ?? 'Pesanan Online' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
