@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">👋 Halo, {{ Auth::guard('web')->user()->name }}! Selamat datang di Dashboard Owner.</h4>

    <div class="row">
        <!-- Total Produk -->
        <div class="col-md-4 mb-3">
            <div class="card text-bg-info">
                <div class="card-body">
                    <h5>Total Produk</h5>
                    <p class="fs-4">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>

        <!-- Total Penjualan oleh Owner Sendiri -->
        <div class="col-md-4 mb-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5>Transaksi Anda</h5>
                    <p class="fs-4">{{ $ownerTransactions->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-md-4 mb-3">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h5>Total Pendapatan</h5>
                    <p class="fs-4">Rp{{ number_format($ownerTransactions->sum('total'), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Transaksi Terakhir oleh Owner -->
    <div class="card mt-4">
        <div class="card-header">Transaksi Anda Terbaru</div>
        <div class="card-body">
            @if ($ownerTransactions->count())
            <ul class="list-group">
                @foreach ($ownerTransactions->take(5) as $trx)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $trx->transaction_id }} — Rp{{ number_format($trx->total, 0, ',', '.') }}</span>
                    <span>{{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}</span>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-muted">Belum ada transaksi yang Anda buat.</p>
            @endif
        </div>
    </div>

    <!-- Navigasi cepat -->
    <div class="mt-4 d-flex flex-wrap gap-2">
        <a href="{{ url('/owner/sales-history') }}" class="btn btn-outline-primary">📄 Riwayat Penjualan</a>
        <a href="{{ route('products.index') }}" class="btn btn-outline-success">📦 Kelola Produk</a>
    </div>
</div>
@endsection