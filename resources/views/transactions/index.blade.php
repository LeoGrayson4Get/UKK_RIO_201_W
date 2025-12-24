@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mt-1 mb-5">Katalog Produk — E-BizMart</h3>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">
        @foreach ($products as $product)
        <div class="col">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <img style="max-width: 100%;" class="img-fluid" src="{{ asset('images/products/' . $product->product_image) }}" alt="{{ $product->product_image }}">
                    <h5 class="mt-3"><strong>{{ $product->product_name }}</strong></h5>
                    <p>Rp{{ number_format($product->product_price, 0, ',', '.') }}</p>
                    <p>{{ optional($product->category)->category_name ?? '-' }}</p>
                    <p><strong>Status Ketersediaan:</strong>
                        {{ $product->product_stock > 0 ? 'Tersedia (' . $product->product_stock . ')' : 'Habis' }}
                    </p>
                    <a href="{{ route('marketplace.show', $product->product_code) }}" class="btn btn-sm btn-primary">Lihat</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection