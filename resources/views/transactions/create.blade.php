@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Buat Transaksi Baru</h4>

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        {{-- PILIH CUSTOMER --}}
        <div class="mb-3">
            <label for="customer_id" class="form-label">Pilih Pelanggan</label>
            <select name="customer_id" id="customer_id" class="form-select" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                @endforeach
            </select>
        </div>

        {{-- PILIH PRODUK DAN JUMLAH --}}
        <div class="mb-3">
            <label class="form-label">Pilih Produk</label>
            <div class="row align-items-end">
                <div class="col-md-6">
                    <select id="product_select" class="form-select">
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->product_code }}" data-name="{{ $product->product_name }}" data-price="{{ $product->product_price }}">
                                {{ $product->product_name }} (Stok: {{ $product->product_stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" id="product_quantity" class="form-control" placeholder="Jumlah" min="1">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-primary w-100" onclick="addToCart()">Tambah</button>
                </div>
            </div>
        </div>

        {{-- TABEL KERANJANG --}}
        <div class="mb-3">
            <h6>Daftar Belanja</h6>
            <table class="table table-bordered" id="cart_table">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="cart_body"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th id="cart_total">Rp0</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- PEMBAYARAN --}}
        <div class="mb-3">
            <label for="payment_id" class="form-label">Metode Pembayaran</label>
            <select name="payment_id" class="form-select" required>
                <option value="">-- Pilih Pembayaran --</option>
                @foreach($payments as $payment)
                    <option value="{{ $payment->payment_id }}">{{ $payment->payment_name }}</option>
                @endforeach
            </select>
        </div>

        {{-- HIDDEN INPUT UNTUK KERANJANG --}}
        <input type="hidden" name="cart_data" id="cart_data">

        <button type="submit" class="btn btn-success">Selesaikan Transaksi</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    let cart = [];

    function addToCart() {
        const select = document.getElementById('product_select');
        const quantity = parseInt(document.getElementById('product_quantity').value);
        const selected = select.options[select.selectedIndex];

        if (!select.value || !quantity || quantity < 1) {
            alert('Silakan pilih produk dan jumlah yang valid.');
            return;
        }

        const productCode = select.value;
        const productName = selected.dataset.name;
        const unitPrice = parseFloat(selected.dataset.price);

        const existing = cart.find(item => item.product_code === productCode);
        if (existing) {
            existing.amount += quantity;
        } else {
            cart.push({ product_code: productCode, product_name: productName, unit_price: unitPrice, amount: quantity });
        }

        updateCartTable();
        document.getElementById('product_quantity').value = '';
    }

    function updateCartTable() {
        const body = document.getElementById('cart_body');
        const totalDisplay = document.getElementById('cart_total');
        body.innerHTML = '';
        let total = 0;

        cart.forEach((item, index) => {
            const subtotal = item.unit_price * item.amount;
            total += subtotal;
            body.innerHTML += `
                <tr>
                    <td>${item.product_name}</td>
                    <td>${item.amount}</td>
                    <td>Rp${item.unit_price.toLocaleString()}</td>
                    <td>Rp${subtotal.toLocaleString()}</td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${index})">Hapus</button></td>
                </tr>
            `;
        });

        totalDisplay.innerText = `Rp${total.toLocaleString()}`;
        document.getElementById('cart_data').value = JSON.stringify(cart);
    }

    function removeItem(index) {
        cart.splice(index, 1);
        updateCartTable();
    }
</script>
@endsection