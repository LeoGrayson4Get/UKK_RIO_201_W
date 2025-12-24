@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="row mb-3">
        <div class="col-md-6">
            <h3>Daftar Barang — E-BizMart</h3>
        </div>
        <div class="col-md-6 d-flex justify-content-end align-items-center">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari nama/kategori..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
            <a href="{{ route('products.create') }}" class="btn btn-success fw-bold fs-5" style="margin-left: 25px;">+ Tambah Barang</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th class="text-center">Kode Barang</th>
                    <th class="text-center">Gambar Barang</th>
                    <th class="text-center">
                        <a class="text-decoration-none text-dark" href="{{ route('products.index', ['sort_by' => 'category_name', 'sort_order' => $sortField === 'category_name' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                            Nama Kategori
                            @if ($sortField === 'category_name')
                            @if ($sortOrder === 'asc') 🔼 @else 🔽 @endif
                            @endif
                        </a>
                    </th>
                    <th class="text-center">
                        <a class="text-decoration-none text-dark" href="{{ route('products.index', ['sort_by' => 'product_name', 'sort_order' => $sortField === 'product_name' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">Nama Barang
                            @if($sortField === 'product_name')
                            @if($sortOrder === 'asc') 🔼 @else 🔽 @endif
                            @endif
                        </a>
                    </th>
                    <th class="text-center">Harga Barang</th>
                    <th class="text-center">Keterangan Barang</th>
                    <th class="text-center">Stok Barang</th>
                    <th class="text-center">Expired Barang</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr>
                    <td>{{ $product->product_code }}</td>
                    <td>
                        @if ($product->product_image)
                        <img src="{{ asset('images/products/' . $product->product_image) }}" class="img-fluid" alt="{{ $product->product_image }}" style="max-width: 100%;">
                        @endif
                    </td>
                    <td>{{ optional($product->category)->category_name ?? '-' }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>Rp {{ number_format($product->product_price, 0, ',', '.') }}</td>
                    <td>{{ $product->product_description }}</td>
                    <td class="text-center">{{ $product->product_stock }}</td>
                    <td>{{ $product->product_expire }}</td>
                    <td>
                        @if ($product->availability_status === 'Tersedia')
                        <span class="badge bg-success">Tersedia</span>
                        @elseif ($product->availability_status === 'Pre-Order')
                        <span class="badge bg-warning text-dark">Pre-Order</span>
                        @else
                        <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->product_code) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                        <form action="{{ route('products.destroy', $product->product_code) }}" class="d-inline" onsubmit="return confirm('Apakah anda yakin untuk menghapus data barang ini?')" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">
                        @if (request('search'))
                        Barang dengan kata kunci <strong>"{{ request('search') }}"</strong> tidak ditemukan.
                        @else
                        Data barang belum tersedia.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection