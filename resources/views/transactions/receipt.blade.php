<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: monospace;
            font-size: 13px;
            margin: 0;
            padding: 10px;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .center {
            text-align: center;
        }
        .section {
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th, td {
            padding: 2px 0;
            text-align: left;
        }
        .total {
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-left {
            text-align: left;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>

<!-- Header untuk transaksi -->
<div class="center">
    <strong>E-BizMart 2025</strong><br>
    Jln. ABC No. 123, Malang<br>
    Telp: 0812-XXXX-XXXX
</div>

<div class="line"></div>

<!-- Data transaksi yang diekspor -->
<div class="section">
    No. Transaksi : {{ $transaction->transaction_id }}<br>
    Tanggal       : {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y, H:i') }}<br>
    Kasir         : {{ $transaction->user->name ?? '-' }}<br>
    Pelanggan     : {{ $transaction->customer->customer_name ?? '-' }}
</div>

<div class="line"></div>

<!-- Tabel detail produk transaksi -->
<table>
    <thead>
        <tr>
            <th>Produk</th>
            <th class="text-right">Qty</th>
            <th class="text-right">Harga</th>
            <th class="text-right">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transaction->details as $detail)
            <tr>
                <td>{{ $detail->product->product_name }}</td>
                <td class="text-right">{{ $detail->amount }}</td>
                <td class="text-right">{{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($detail->sub_total, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="line"></div>

<!-- Informasi total transaksi -->
<div class="section">
    <table>
        <tr>
            <td class="text-left">Total</td>
            <td class="text-right">Rp{{ number_format($transaction->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-left">Metode Bayar</td>
            <td class="text-right">{{ $transaction->payment->payment_name }}</td>
        </tr>
        <tr>
            <td class="text-left">Status</td>
            <td class="text-right">{{ $transaction->transaction_status }}</td>
        </tr>
    </table>
</div>

<div class="line"></div>

<div class="center">
    Terima kasih telah berbelanja!<br>
    Barang yang dibeli tidak dapat ditukar
</div>

<div class="line"></div>

</body>
</html>