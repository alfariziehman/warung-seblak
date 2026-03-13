<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - {{ $transaction->transaction_code }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            color: #333;
            width: 80mm;
            margin: 0 auto;
        }
        .container {
            padding: 5px;
        }
        .header, .footer {
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 2px 0;
            font-size: 12px;
        }
        .content table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .content th, .content td {
            padding: 3px 0;
        }
        .content .item-row td {
            border-bottom: 1px dashed #ccc;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 10px;
        }
        .total-section td {
            font-weight: bold;
        }
        .footer p {
            font-size: 11px;
            margin-top: 10px;
        }
        .divider {
            border-top: 1px dashed #333;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Seblak Prasmanan</h1>
            <p>Jl. Seblak Raya No. 123, Jakarta</p>
            <p>Telp: 0812-3456-7890</p>
        </div>

        <div class="divider"></div>

        <table style="font-size: 12px; width: 100%;">
            <tr>
                <td>No Struk:</td>
                <td class="text-right">{{ $transaction->transaction_code }}</td>
            </tr>
            <tr>
                <td>Kasir:</td>
                <td class="text-right">{{ $transaction->cashier->name }}</td>
            </tr>
            <tr>
                <td>Tanggal:</td>
                <td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="content">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->transactionItems as $item)
                    <tr class="item-row">
                        <td>{{ $item->product->name }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="divider"></div>

            <table class="total-section">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>

        <div class="divider"></div>

        <div class="footer">
            <p>Terima kasih atas kunjungan Anda!</p>
        </div>
    </div>
</body>
</html>
