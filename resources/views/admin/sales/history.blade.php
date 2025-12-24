@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Riwayat Penjualan</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Nama User</th>
                    <th>Nama Pelanggan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Menampilkan setiap pengguna dan transaksi mereka -->
                @foreach ($transactions as $transaction)
                    <tr>
                        <!-- Nama User: Menampilkan nama berdasarkan role -->
                        <td>
                            @if ($user->role === 'Admin' || $user->role === 'Owner')
                                {{ $transaction->user->name }}
                            @elseif ($user->role === 'Customer')
                                {{ $transaction->customer->customer_name }}
                            @endif
                        </td>

                        <!-- Nama Pelanggan -->
                        <td>
                            {{ $transaction->customer->customer_name ?? '-' }}
                        </td>

                        <!-- Tombol Aksi: Tampilkan Transaksi -->
                        <td>
                            <a href="{{ route('transactions.show', $transaction->transaction_id) }}" class="btn btn-info btn-sm">Tampilkan Transaksi</a>
                        </td>
                    </tr>
                @endforeach
                
                @if ($transactions->isEmpty())
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data transaksi.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection