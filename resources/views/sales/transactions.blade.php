@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Detail Transaksi</h2>

    <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">← Kembali</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID Transaksi</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $trx)
                <tr>
                    <td>{{ $trx->transaction_id }}</td>
                    <td>
                        <ul>
                            @foreach ($trx->details as $d)
                                <li>{{ $d->product->product_name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <ul>
                            @foreach ($trx->details as $d)
                                <li>{{ $d->amount }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>Rp{{ number_format($trx->total, 0, ',', '.') }}</td>
                    <td>{{ $trx->date }}</td>
                    <td>
                        @if ($trx->transaction_status === 'Selesai')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ $trx->transaction_status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('transactions.exportTransactionPdf', $trx->transaction_id) }}" class="btn btn-danger">Export PDF</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection