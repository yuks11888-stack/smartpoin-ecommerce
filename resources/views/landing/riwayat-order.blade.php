
@extends('landing.layouts.app')
@section('content')
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                    <span>Riwayat Pesanan</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Order History Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="place-order">
                    <h4>Riwayat Pesanan Saya</h4>

                    @forelse ($orders as $order)
                    <div class="order-total mb-4">
                        <ul class="order-table">
                            <li>
                                Nomor Pesanan
                                <span>{{ $order->nomor_pesanan }}</span>
                            </li>

                            <li class="fw-normal">
                                Tanggal Pesanan
                                <span>{{ $order->created_at->format('d-m-Y H:i') }}</span>
                            </li>

                            <li class="fw-normal">
                                Metode Pembayaran
                                <span>{{ $order->metode_pembayaran }}</span>
                            </li>

                            <li class="fw-normal">
                                Subtotal
                                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </li>
                            

                            <li class="fw-normal">
                                Total Pembayaran
                                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </li>

                            <li class="fw-normal">
                                Status Pembayaran
                                <span>{{ $order->status_pembayaran }}</span>
                            </li>

                            <li class="fw-normal">
                                Status Pesanan
                                <span>{{ $order->status_pesanan }}</span>
                            </li>
                        </ul>

                        <div class="order-btn">
                            <a href="{{ route('DetailOrder', $order->id) }}" class="site-btn place-btn">
                                Detail Pesanan
                            </a>
                        </div>

                        @if ($order->status_pembayaran == 'Pending')
                        <div class="order-btn">
                            <a href="{{ route('PaymentPage', $order->id) }}" class="site-btn place-btn">
                                Lanjutkan Pembayaran
                            </a>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center mt-4">
                        <p>Belum ada riwayat pesanan.</p>
                        <a href="{{ route('Product') }}" class="primary-btn">
                            Mulai Belanja
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Order History Section End -->
@endsection
