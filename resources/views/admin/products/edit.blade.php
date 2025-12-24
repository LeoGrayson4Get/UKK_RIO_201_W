@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Edit Barang</h3>
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('products.update', $product->product_code) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-12">
                <label for="category_id" class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->category_id }}" {{ $product->category_id == $category->category_id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-12">
            <label for="product_name" class="form-label">Nama Barang</label>
            <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
        </div>

        <div class="col-md-12">
            <label for="product_image" class="form-label">Gambar Produk</label>
            <input type="file" name="product_image" class="form-control">
        </div>

        <div class="col-md-12">
            <label for="product_price" class="form-label">Harga</label>
            <input type="number" name="product_price" class="form-control" value="{{ old('product_price', $product->product_price) }}" required>
        </div>

        <div class="col-md-12">
            <label for="product_description" class="form-label">Keterangan</label>
            <textarea name="product_description" class="form-control" rows="3" required>{{ old('product_description', $product->product_description) }}</textarea>
        </div>

        <div class="col-md-12">
            <label for="product_stock" class="form-label">Stok</label>
            <input type="number" name="product_stock" class="form-control" value="{{ old('product_stock', $product->product_stock) }}" required>
        </div>

        <div class="col-md-12">
            <label for="product_expire" class="form-label">Tanggal Expired</label>
            <input type="date" name="product_expire" class="form-control" value="{{ old('product_expire', $product->product_expire) }}" required>
        </div>

        <div class="col-md-12">
            <label for="availability_status" class="form-label">Status Ketersediaan</label>
            <select name="availability_status" class="form-select" required>
                <option value="Tersedia" {{ $product->availability_status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Habis" {{ $product->availability_status === 'Habis' ? 'selected' : '' }}>Habis</option>
                <option value="Pre-Order" {{ $product->availability_status === 'Pre-Order' ? 'selected' : '' }}>Pre-Order</option>
            </select>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection