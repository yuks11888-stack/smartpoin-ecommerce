@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Customer Details</h5>

    <div class="card">
        <div class="card-body">
            <h5>{{ $customer->name }}</h5>
            <p class="mb-1">Email: {{ $customer->email }}</p>
            <p class="mb-1">Terdaftar: {{ $customer->created_at->format('d M Y') }}</p>
            <p class="mb-0">Total Pesanan: Rp{{ number_format($orders->sum('total'), 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order Id</th>
                            <th>Alamat</th>
                            <th>Total</th>
                            <th>Status Bayar</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->alamat_lengkap }}, {{ $order->kota }}</td>
                            <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>{{ $order->status_pembayaran }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="{{ route('AdminCustomers') }}" class="btn btn-light">Kembali</a>
</main>
@endsection