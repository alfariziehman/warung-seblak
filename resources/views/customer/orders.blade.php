@extends('layouts.customer')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Pesanan Saya</h1>
    </div>

    <!-- Orders Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan</h6>
        </div>
        <div class="card-body">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->transaction_code }}</strong></td>
                                <td>{{ $order->created_at->format('d F Y, H:i') }}</td>
                                <td>{{ $order->formatted_total }}</td>
                                <td>
                                    @if($order->status === 'completed')
                                        <span class="badge badge-success">Selesai</span>
                                    @elseif($order->status === 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge badge-info">Diproses</span>
                                    @else
                                        <span class="badge badge-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-bag fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-500">Anda belum memiliki pesanan.</h5>
                    <p class="text-gray-400">Mari mulai memesan seblak favorit Anda!</p>
                    <a href="{{ route('products') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-shopping-cart"></i> Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
