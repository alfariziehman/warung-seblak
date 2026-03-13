<!DOCTYPE html>
<html>
<head>
    <title>Laporan Harian Kasir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
        }
        .header p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .summary {
            margin-top: 20px;
            width: 50%;
            float: right;
        }
        .summary td {
            border: none;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan Harian</h1>
        <p><strong>Kasir:</strong> {{ $cashierName }}</p>
        <p><strong>Tanggal:</strong> {{ $reportDate }}</p>
    </div>

    <h3>Ringkasan</h3>
    <table class="summary">
        <tr>
            <td>Total Pendapatan:</td>
            <td class="text-right"><strong>Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Jumlah Transaksi:</td>
            <td class="text-right"><strong>{{ $dailyTransactionsCount }}</strong></td>
        </tr>
    </table>

    <div style="clear:both;"></div>

    <h3 style="margin-top: 20px;">Detail Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Kode Transaksi</th>
                <th>Pelanggan</th>
                <th class="text-right">Total</th>
                <th>Metode Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dailyTransactions as $transaction)
            <tr>
                <td>{{ $transaction->created_at->format('H:i:s') }}</td>
                <td>{{ $transaction->transaction_code }}</td>
                <td>{{ $transaction->user->name ?? 'Pelanggan Langsung' }}</td>
                <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada transaksi hari ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
