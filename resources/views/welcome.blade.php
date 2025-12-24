@extends('layouts.app')

@section('content')
<div class="text-center mt-5 mb-5">
    <h2 class="mb-5">Welcome to <span class="text-primary">E-BizMart 2025</span> 🎉</h2>
    <p class="mb-5">Modern digital store solutions for today's business needs.
        <br> Serving you to buy goods easily!
    </p>
</div>
<div class="container mb-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <span style="font-size: 3rem;">🛍️</span>
            <h5 class="mt-2">Belanja Mudah</h5>
            <p>Proses checkout cepat tanpa ribet, cocok untuk kebutuhan harian maupun grosir.</p>
        </div>
        <div class="col-md-4 mb-4">
            <span style="font-size: 3rem;">📊</span>
            <h5 class="mt-2">Laporan Penjualan</h5>
            <p>Admin dan pemilik dapat melihat riwayat dan performa penjualan kapan saja.</p>
        </div>
        <div class="col-md-4 mb-4">
            <span style="font-size: 3rem;">👥</span>
            <h5 class="mt-2">Akses Multi Role</h5>
            <p>Sistem dirancang untuk admin, staf kasir, pemilik, dan pelanggan.</p>
        </div>
    </div>
</div>
<div class="text-center mb-5">
    <h5 class="mb-3">Siap untuk mulai belanja atau kelola toko Anda?</h5>
    <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">Login Sekarang</a>
</div>
<div class="container mb-5">
    <div class="card p-4 shadow-sm">
        <h4 class="text-center mb-3">Tentang E-BizMart 2025</h4>
        <p class="text-center">
            E-BizMart 2025 adalah platform toko digital modern yang dirancang untuk memudahkan transaksi antara pelanggan dan pemilik usaha.
            Dengan sistem yang cepat, aman, dan mudah digunakan, kami hadir untuk membantu bisnis Anda tumbuh lebih baik.
        </p>
    </div>
</div>
<div class="container mb-5">
    <h4 class="text-center mb-4">Apa Kata Mereka?</h4>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <p>"Sangat membantu untuk urusan toko harian saya. Interface-nya juga mudah dipakai!"</p>
                <strong>- Andi, Pemilik Toko</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <p>"Belanja dari rumah jadi lebih simpel, apalagi langsung dapet struk digitalnya."</p>
                <strong>- Rina, Pelanggan</strong>
            </div>
        </div>
    </div>
</div>
@endsection