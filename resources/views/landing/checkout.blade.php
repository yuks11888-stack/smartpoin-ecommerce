@extends('landing.layouts.app')
@section('content')
    <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text product-more">
                        <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                        <a href="{{ route('Product') }}">Shop</a>
                        <span>Checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Shopping Cart Section Begin -->
    <section class="checkout-section spad">
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('CheckoutStore') }}" method="POST" class="checkout-form">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Informasi Pengiriman</h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="fir">Nama Depan<span>*</span></label>
                                <input type="text" id="fir" name="nama_depan" value="{{ old('nama_depan') }}">
                            </div>
                            <div class="col-lg-6">
                                <label for="last">Nama Belakang</label>
                                <input type="text" id="last" name="nama_belakang" value="{{ old('nama_belakang') }}">
                            </div>
                            <div class="col-lg-12">
                                <label for="street">Alamat Lengkap<span>*</span></label>
                                <input type="text" id="street" class="street-first" name="alamat" value="{{ old('alamat') }}" placeholder="Nama jalan, nomor rumah">
                                <input type="text" name="alamat_detail" value="{{ old('alamat_detail') }}" placeholder="RT/RW, kelurahan, kecamatan">
                            </div>
                            <div class="col-lg-12">
                                <label for="zip">Kode Pos (Opsional)</label>
                                <input type="text" id="zip" name="kode_pos" value="{{ old('kode_pos') }}">
                            </div>
                             <div class="col-lg-12">
                                <label for="town">Kota / Kabupaten<span>*</span></label>
                                <input type="text" id="town" name="kota" value="{{ old('kota') }}">
                            </div>
                            <div class="col-lg-6">
                                <label for="email">Alamat Email<span>*</span></label>
                                <input type="text" id="email" name="email" value="{{ old('email', Auth::user()->email) }}">
                            </div>
                            <div class="col-lg-6">
                                <label for="phone">Nomor Telepon<span>*</span></label>
                                <input type="text" id="phone" name="telepon" value="{{ old('telepon') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="checkout-content">
                            <input type="text" placeholder="Masukkan kode voucher">
                        </div>
                        <div class="place-order">
                            <h4>Pesanan Anda</h4>
                            <div class="order-total">
                                <ul class="order-table">
                                    <li>Produk <span>Total</span></li>
                                    @foreach ($keranjang as $item)
                                    <li class="fw-normal">{{ $item['nama'] }} x {{ $item['jumlah'] }} <span>Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span></li>
                                    @endforeach
                                    <li class="fw-normal">Subtotal <span>Rp{{ number_format($total, 0, ',', '.') }}</span></li>
                                    <li class="total-price">Total <span>Rp{{ number_format($total, 0, ',', '.') }}</span></li>
                                </ul>

                                <div class="order-btn">
                                    <button type="submit" class="site-btn place-btn">Buat Pesanan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection