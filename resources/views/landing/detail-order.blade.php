
@extends('landing.layouts.app')
@section('content')
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                    <a href="{{ route('RiwayatOrder') }}">Riwayat Pesanan</a>
                    <span>Detail Pesanan</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Detail Order Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="place-order">
                    <h4>Detail Pesanan</h4>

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
                                Nama Penerima
                                <span>{{ $order->nama_depan }} {{ $order->nama_belakang }}</span>
                            </li>

                            <li class="fw-normal">
                                Email
                                <span>{{ $order->email }}</span>
                            </li>

                            <li class="fw-normal">
                                Nomor Telepon
                                <span>{{ $order->nomor_telepon }}</span>
                            </li>

                            <li class="fw-normal">
                                Negara
                                <span>{{ $order->negara }}</span>
                            </li>

                            <li class="fw-normal">
                                Alamat
                                <span>{{ $order->alamat_lengkap }}, {{ $order->kota }} {{ $order->kode_pos }}</span>
                            </li>

                            <li class="fw-normal">
                                Metode Pembayaran
                                <span>{{ $order->metode_pembayaran }}</span>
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
                    </div>

                    <h4>Produk yang Dipesan</h4>

                    <div class="order-total mb-4">
                        <ul class="order-table">
                            <li>Produk <span>Subtotal</span></li>

                            @foreach ($order->orderItems as $item)
                            <li class="fw-normal">
                                {{ $item->product->nama ?? 'Produk tidak tersedia' }}
                                x {{ $item->jumlah }}
                                @if ($item->warna || $item->varian)
                                    <br><small>{{ $item->warna }} {{ $item->warna && $item->varian ? '/' : '' }} {{ $item->varian }}</small>
                                @endif
                                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                            @endforeach

                            <li class="fw-normal">
                                Subtotal
                                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </li>

                            <li class="total-price">
                                Total Pembayaran
                                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="order-btn">
                        <a href="{{ route('RiwayatOrder') }}" class="site-btn place-btn">
                            Kembali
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
            </div>
        </div>
    </div>
</section>
<!-- Detail Order Section End -->
@endsection
