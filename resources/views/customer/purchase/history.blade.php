@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Riwayat Pembelian</h3>

    @forelse ($transactions as $transaction)
    <div class="card mb-3">
        <div class="card-header bg-light">
            <strong>Transaksi #{{ $transaction->transaction_id }}</strong> - {{ $transaction->date }}
        </div>
        <div class="card-body">
            <p><strong>Metode Pembayaran:</strong> {{ $transaction->payment->payment_name }}</p>
            <p><strong>Status:</strong> {{ $transaction->transaction_status }}</p>
            <p><strong>Total:</strong> Rp{{ number_format($transaction->total, 0, ',', '.') }}</p>

            <table class="table table-sm table-bordered mt-3">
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

            <a href="{{ route('customer.purchase.detail', $transaction->transaction_id) }}" class="btn btn-primary btn-sm mt-2">
                Lihat Detail
            </a>

            <a href="{{ route('customer.transactions.exportPdf', $transaction->transaction_id) }}" class="btn btn-outline-secondary btn-sm mt-2">
                Cetak Struk
            </a>
        </div>
    </div>
    @empty
        <p>Belum ada riwayat pembelian.</p>
    @endforelse
</div>
@endsection