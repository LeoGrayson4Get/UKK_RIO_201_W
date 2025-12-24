@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary mb-3">← Kembali</a> 
    <br>
    <h2>Detail Transaksi</h2>
    <p><strong>Nomor Transaksi:</strong> {{ $transaction->transaction_id }}</p>
    <p><strong>Pembeli:</strong> {{ $transaction->customer->customer_name ?? '-' }}</p>
    <p><strong>Kasir:</strong> {{ $transaction->user->name ?? '-' }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ $transaction->payment->payment_name ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $transaction->date }}</p>
    <p><strong>Status:</strong> {{ $transaction->transaction_status }}</p>

    <hr>

    @foreach ($transaction->details as $detail)
        <div class="mb-3">
            <h4>{{ $detail->product->product_name }}</h4>
            <p>Jumlah: {{ $detail->amount }}</p>
            <p>Harga Satuan: Rp{{ number_format($detail->unit_price, 0, ',', '.') }}</p>
            <p>Subtotal: Rp{{ number_format($detail->sub_total, 0, ',', '.') }}</p>
        </div>
    @endforeach

    <hr>
    <h4>Total Transaksi: Rp{{ number_format($transaction->total, 0, ',', '.') }}</h4>

    <a href="{{ route('transactions.exportPdf', $transaction->transaction_id) }}" class="btn btn-outline-primary mt-3">
        Cetak Struk
    </a>
</div>
@endsection