@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Riwayat Penjualan Anda (Owner)</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>ID Penjualan</th>
                    <th>Nama Pelanggan</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $sale)
                    <tr>
                        <td>{{ $sale->transaction_id }}</td>
                        <td>{{ $sale->customer->customer_name ?? '-' }}</td>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach ($sale->details as $detail)
                                    <li>{{ $detail->product->product_name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <ul class="mb-0 ps-3">
                                @foreach ($sale->details as $detail)
                                    <li>{{ $detail->amount }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>Rp{{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y') }}</td>
                        <td>
                            @if ($sale->transaction_status === 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $sale->transaction_status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('marketplace.show', $sale->transaction_id) }}" class="btn btn-info btn-sm mb-1">Detail</a>
                            <a href="{{ route('owner.transactions.exportPdf', $sale->transaction_id) }}" class="btn btn-outline-danger btn-sm">Export PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection