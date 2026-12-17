@extends('landing.layouts.app')
@section('content')
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                    <span>Pesanan Saya</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Order History Section Begin -->
<section class="spad">
    <div class="container">
        <h4 class="mb-4">Pesanan Saya</h4>

        @if ($orders->isEmpty())
        <div class="text-center py-5">
            <p>Belum ada riwayat pesanan.</p>
            <a href="{{ route('Product') }}" class="primary-btn">Mulai Belanja</a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->nomor_pesanan }}</td>
                        <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $order->metode_pembayaran }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $order->status_pembayaran == 'Berhasil' ? 'bg-success' : ($order->status_pembayaran == 'Pending' ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $order->status_pembayaran }}</span>
                        </td>
                        <td>{{ $order->status_pesanan }}</td>
                        <td>
                            <a href="{{ route('DetailOrder', $order->id) }}" class="btn btn-sm btn-dark">Detail</a>
                            @if ($order->status_pembayaran == 'Pending')
                            <a href="{{ route('PaymentPage', $order->id) }}" class="btn btn-sm btn-warning">Bayar</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</section>
<!-- Order History Section End -->
@endsection
