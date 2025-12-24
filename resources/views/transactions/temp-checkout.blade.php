@extends('layouts.app') {{-- atau layout yang kamu pakai --}}

@section('title', 'Konfirmasi Pembelian')

@section('content')
<div class="container mt-5">
    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-4">← Kembali</a>
    <h3 class="mb-4">🛒 Konfirmasi Pembelian</h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (!empty($cart) && count($cart) > 0)
        <form action="{{ route('buy.process') }}" method="POST">
            @csrf

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                        @endphp
    
                        @foreach ($cart as $item)
                            @php
                                $subtotal = $item['product_price'] * $item['amount'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td>{{ $item['product_name'] }}</td>
                                <td>Rp{{ number_format($item['product_price'], 0, ',', '.') }}</td>
                                <td>{{ $item['amount'] }}</td>
                                <td>Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('buy.remove', $item['product_code']) }}" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        @endforeach
    
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total</strong></td>
                            <td colspan="2"><strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <label for="payment_id" class="form-label">Metode Pembayaran</label>
                <select name="payment_id" id="payment_id" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    @foreach ($payments as $payment)
                        <option value="{{ $payment->payment_id }}">{{ $payment->payment_name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Selesaikan Transaksi</button>
        </form>
    @else
        <div class="alert alert-info">
            Tidak ada barang dalam daftar konfirmasi.
        </div>
    @endif
</div>
@endsection