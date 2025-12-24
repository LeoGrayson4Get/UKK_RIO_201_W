@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">Tambah Barang Baru</h3>
        @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-12">
                <label for="product_name" class="form-label">Nama Barang</label>
                <input type="text" name="product_name" class="form-control" required>
            </div>
            
            <div class="col-md-12">
                <label for="product_image" class="form-label">Gambar Produk</label>
                <input type="file" name="product_image" class="form-control">
            </div>

            <div class="col-md-12">
                <label for="product_price" class="form-label">Harga Barang</label>
                <input type="number" name="product_price" class="form-control" required>
            </div>

            <div class="col-md-12">
                <label for="product_description" class="form-label">Keterangan Barang</label>
                <textarea name="product_description" class="form-control" rows="3"></textarea>
            </div>

            <div class="col-md-12">
                <label for="product_stock" class="form-label">Stok Barang</label>
                <input type="number" name="product_stock" class="form-control" required>
            </div>

            <div class="col-md-12">
                <label for="product_expire" class="form-label">Expire Barang</label>
                <input type="date" name="product_expire" class="form-control" required>
            </div>

            <div class="col-md-12">
                <label for="availability_status" class="form-label">Status Ketersediaan</label>
                <select name="availability_status" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Status Ketersediaan --</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Pre-Order">Pre-Order</option>
                    <option value="Habis">Habis</option>
                </select>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
@endsection