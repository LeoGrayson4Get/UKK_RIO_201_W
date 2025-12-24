@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('customer.purchase.history') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <h4>Detail Transaksi #{{ $transaction->transaction_id }}</h4>
    <p><strong>Tanggal:</strong> {{ $transaction->date }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $transaction->payment->payment_name }}</p>
    <p><strong>Status Transaksi:</strong> {{ $transaction->transaction_status }}</p>
    <p><strong>Total:</strong> Rp{{ number_format($transaction->total, 0, ',', '.') }}</p>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->details as $detail)
            <tr>
                <td>{{ $detail->product_code }}</td>
                <td>{{ $detail->product->product_name }}</td>
                <td>{{ $detail->amount }}</td>
                <td>Rp{{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($detail->sub_total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('customer.transactions.exportPdf', $transaction->transaction_id) }}" class="btn btn-outline-secondary mt-3">
        Cetak Struk
    </a>
</div>
@endsection