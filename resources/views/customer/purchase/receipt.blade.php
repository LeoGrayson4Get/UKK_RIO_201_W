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
        .text-right {
            text-align: right;
        }
        .text-left {
            text-align: left;
        }
        .print-button {
            display: block;
            margin: 20px auto;
            padding: 6px 12px;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="center">
    <a href="{{ route('customer.purchase.history') }}" class="print-button">← Kembali ke Riwayat</a>
</div>

    <div class="center">
        <strong>E-BizMart 2025</strong><br>
        Jln. ABC No. 123, Malang<br>
        Telp: 0812-XXXX-XXXX
    </div>

    <div class="line"></div>

    <div class="section">
        No. Transaksi : {{ $transaction->transaction_id }}<br>
        Tanggal       : {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y, H:i') }}<br>
        Kasir         : {{ $transaction->user->name ?? '-' }}<br>
        Pelanggan     : {{ $transaction->customer->customer_name ?? '-' }}
    </div>

    <div class="line"></div>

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

    <div class="center">
        <button onclick="window.print()" class="print-button">🖨️ Cetak Struk</button>
        <a href="{{ route('customer.transactions.exportPdf', $transaction->transaction_id) }}">⬇️ Download PDF</a>
    </div>

</body>
</html>