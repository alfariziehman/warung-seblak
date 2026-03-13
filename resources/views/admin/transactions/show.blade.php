@extends('layouts.admin')

@section('title', 'Detail Transaksi - ' . $transaction->transaction_code)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Transaksi</h1>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Transaksi
        </a>
    </div>

    <div class="row">
        <!-- Transaction Details -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kode Transaksi: {{ $transaction->transaction_code }}</h6>
                </div>
                <div class="card-body">
                    <h5>Item Pesanan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaction->transactionItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total</strong></td>
                                    <td><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @if($transaction->notes)
                        <div class="mt-3">
                            <strong>Catatan Pelanggan:</strong>
                            <p class="text-muted">{{ $transaction->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer & Status -->
        <div class="col-lg-4">
            <!-- Status Update -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status Transaksi</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transactions.updateStatus', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Ubah Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $transaction->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ $transaction->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pelanggan</h6>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> {{ $transaction->user->name }}</p>
                    <p><strong>Email:</strong> {{ $transaction->user->email }}</p>
                    <p><strong>Telepon:</strong> {{ $transaction->user->phone ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $transaction->user->address ?? '-' }}</p>
                    <hr>
                    <p><strong>Metode Pembayaran:</strong> {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</p>
                    <p><strong>Tanggal Pesan:</strong> {{ $transaction->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
