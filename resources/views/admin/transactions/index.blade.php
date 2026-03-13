@extends('layouts.admin')

@section('title', 'Manajemen Transaksi - Admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Transaksi</h1>
    </div>

    <!-- Transactions Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Semua Transaksi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td><strong>{{ $transaction->transaction_code }}</strong></td>
                            <td>{{ $transaction->user->name }}</td>
                            <td>{{ $transaction->cashier->name ?? 'Online Order' }}</td>
                            <td>{{ $transaction->formatted_total }}</td>
                            <td>
                                @if($transaction->payment_method == 'cash')
                                    <span class="badge badge-success">Tunai</span>
                                @elseif($transaction->payment_method == 'transfer')
                                    <span class="badge badge-info">Transfer</span>
                                @else
                                    <span class="badge badge-primary">E-Wallet</span>
                                @endif
                            </td>
                            <td>
                                @if($transaction->status === 'completed')
                                    <span class="badge badge-success">Selesai</span>
                                @elseif($transaction->status === 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($transaction->status === 'processing')
                                    <span class="badge badge-info">Diproses</span>
                                @else
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.transactions.show', $transaction->id) }}" 
                                   class="btn btn-info btn-sm" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($transactions->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
