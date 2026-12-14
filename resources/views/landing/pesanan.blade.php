@extends('landing.layouts.app')
@section('content')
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

    <section class="checkout-section spad">
        <div class="container">
            <div class="checkout-form">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3">
                        <div class="place-order">
                            <h4>Pesanan #{{ $order->id }}</h4>
                            <div class="order-total">
                                <ul class="order-table">
                                    <li>Produk <span>Total</span></li>
                                    @foreach ($order->items as $item)
                                    <li class="fw-normal">{{ $item->nama }} x {{ $item->jumlah }} <span>Rp{{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</span></li>
                                    @endforeach
                                    <li class="total-price">Total <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span></li>
                                     <li class="fw-normal">Penerima <span>{{ $order->nama_penerima }}</span></li>
                                    <li class="fw-normal">Status <span>{{ $order->status }}</span></li>
                                </ul>
                                <div class="order-btn">
                                    <a href="{{ route('Product') }}" class="site-btn place-btn">Belanja Lagi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection