@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    <br>
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($product->product_image)
        <img src="{{ asset('images/products/' . $product->product_image) }}" class="img-fluid mb-3" alt="{{ $product->product_name }}">
    @endif

    <h3>{{ $product->product_name }}</h3>
    <p>Kategori: {{ $product->category->category_name }}</p>
    <p>Harga: Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
    <p>Stok: {{ $product->product_stock }}</p>
    <p>Status: {{ $product->availability_status }}</p>

    @php
        $pajak = $product->product_price * 0.10;
        $total = $product->product_price + $pajak;
    @endphp

    <p><strong>Pajak 10%:</strong> Rp{{ number_format($pajak, 0, ',', '.') }}</p>
    <p><strong>Total (dengan pajak):</strong> Rp{{ number_format($total, 0, ',', '.') }}</p>

    <form action="{{ route('marketplace.temp.add', $product->product_code) }}" method="POST">
        @csrf
        <div class="mb-2">
            <label for="amount" class="form-label">Jumlah:</label>
            <input type="number" name="amount" id="amount" class="form-control" min="1" max="{{ $product->product_stock }}" value="1" required>
        </div>

        <!-- <div class="mb-2">
            <label for="payment_id" class="form-label">Metode Pembayaran:</label>
            <select name="payment_id" id="payment_id" class="form-select" required>
                @foreach ($payments as $payment)
                    <option value="{{ $payment->payment_id }}">{{ $payment->payment_name }}</option>
                @endforeach
            </select>
        </div> -->

        <button class="btn btn-primary">+ Tambahkan ke Daftar</button>
        <a href="{{ route('marketplace.temp.checkout') }}" class="btn btn-success">Lihat Daftar & Checkout</a>
    </form>
</div>
@endsection