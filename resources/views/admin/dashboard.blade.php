@extends('layouts.app')

@section('content')
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <p class="card-text fs-4">{{ $totalProducts }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Transaksi</h5>
                <p class="card-text fs-4">{{ $totalTransactions }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pelanggan Terdaftar</h5>
                <p class="card-text fs-4">{{ $totalCustomers }}</p>
            </div>
        </div>
    </div>
</div>
<div class="card mt-5">
    <div class="card-header">Transaksi Terbaru</div>
    <div class="card-body">
        @if ($recentTransactions->count())
        <ul class="list-group">
            @foreach ($recentTransactions as $trx)
            <li class="list-group-item d-flex justify-content-between">
                <span>
                    {{ $trx->transaction_id }} -
                    @if ($trx->customer)
                    {{ $trx->customer->customer_name }}
                    @elseif ($trx->user)
                    {{ $trx->user->name }}
                    @else
                    Tidak diketahui
                    @endif
                </span>
                <span>Rp{{ number_format($trx->total, 0, ',', '.') }}</span>
            </li>
            @endforeach
        </ul>
        @else
        <p>Tidak ada transaksi terbaru.</p>
        @endif
    </div>
</div>
<div class="card mt-4">
    <div class="card-header bg-danger text-white">⚠️ Stok Hampir Habis</div>
    <div class="card-body">
        @if ($lowStockProducts->count())
        <ul class="list-group">
            @foreach ($lowStockProducts as $item)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $item->product_name }}</span>
                <span class="text-danger">{{ $item->product_stock }} pcs</span>
            </li>
            @endforeach
        </ul>
        @else
        <p>Semua stok aman 💪</p>
        @endif
    </div>
</div>
<div class="mt-4 d-flex flex-wrap gap-2">
    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Kelola Produk</a>
    <a href="{{ route('transactions.salesHistory') }}" class="btn btn-outline-success">Riwayat Transaksi</a>
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Marketplace</a>
</div>
@endsection