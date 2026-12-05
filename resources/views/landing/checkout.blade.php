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
            <form action="#" class="checkout-form">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="checkout-content">
                            <a href="{{ route('Login') }}" class="content-btn">Klik di sini untuk login</a>
                        </div>
                        <h4>Informasi Pengiriman</h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="fir">Nama Depan<span>*</span></label>
                                <input type="text" id="fir">
                            </div>
                            <div class="col-lg-6">
                                <label for="last">Nama Belakang<span>*</span></label>
                                <input type="text" id="last">
                            </div>
                            <div class="col-lg-12">
                                <label for="cun-name">Nama Perusahaan (Opsional)</label>
                                <input type="text" id="cun-name">
                            </div>
                            <div class="col-lg-12">
                                <label for="cun">Negara<span>*</span></label>
                                <input type="text" id="cun" value="Indonesia">
                            </div>
                            <div class="col-lg-12">
                                <label for="street">Alamat Lengkap<span>*</span></label>
                                <input type="text" id="street" class="street-first" placeholder="Nama jalan, nomor rumah">
                                <input type="text" placeholder="RT/RW, kelurahan, kecamatan">
                            </div>
                            <div class="col-lg-12">
                                <label for="zip">Kode Pos (Opsional)</label>
                                <input type="text" id="zip">
                            </div>
                            <div class="col-lg-12">
                                <label for="town">Kota / Kabupaten<span>*</span></label>
                                <input type="text" id="town">
                            </div>
                            <div class="col-lg-6">
                                <label for="email">Alamat Email<span>*</span></label>
                                <input type="text" id="email">
                            </div>
                            <div class="col-lg-6">
                                <label for="phone">Nomor Telepon<span>*</span></label>
                                <input type="text" id="phone">
                            </div>
                            <div class="col-lg-12">
                                <div class="create-item">
                                    <label for="acc-create">
                                        Buat akun baru?
                                        <input type="checkbox" id="acc-create">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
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
                                    <li class="fw-normal">Samsung Galaxy Buds x 1 <span>Rp 1.500.000</span></li>
                                    <li class="fw-normal">Powerbank 20.000 mAh x 1 <span>Rp 500.000</span></li>
                                    <li class="fw-normal">Kabel USB-C Fast Charging x 1 <span>Rp 150.000</span></li>
                                    <li class="fw-normal">Subtotal <span>Rp 2.150.000</span></li>
                                    <li class="total-price">Total <span>Rp 2.150.000</span></li>
                                </ul>
                                <div class="payment-check">
                                    <div class="pc-item">
                                        <label for="pc-check">
                                            Transfer Bank
                                            <input type="checkbox" id="pc-check">
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <div class="pc-item">
                                        <label for="pc-paypal">
                                            E-Wallet / QRIS
                                            <input type="checkbox" id="pc-paypal">
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                </div>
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