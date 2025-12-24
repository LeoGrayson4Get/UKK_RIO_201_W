@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Ringkasan Penjualan</h2>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Nama User</th>
                    <th>Nama Pelanggan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>-</td>
                        <td>
                            <a href="{{ route('sales.byUser', $user->user_id) }}" class="btn btn-info btn-sm">Tampilkan Transaksi</a>
                        </td>
                    </tr>
                @endforeach

                @foreach ($customers as $customer)
                    <tr>
                        <td>-</td>
                        <td>{{ $customer->customer_name }}</td>
                        <td>
                            <a href="{{ route('sales.byCustomer', $customer->customer_id) }}" class="btn btn-info btn-sm">Tampilkan Transaksi</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection