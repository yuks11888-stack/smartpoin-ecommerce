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
                        <span>Keranjang Belanja</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="cart-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th class="p-name">Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th><i class="ti-close"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="cart-pic first-row"><img src="{{ asset('assets/img/cart-page/product-1.jpg') }}" alt=""></td>
                                    <td class="cart-title first-row">
                                        <h5>Samsung Galaxy A56 5G</h5>
                                    </td>
                                    <td class="p-price first-row">Rp5.499.000</td>
                                    <td class="qua-col first-row">
                                        <div class="quantity">
                                            <div class="pro-qty">
                                                <input type="text" value="1">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="total-price first-row">Rp5.499.000</td>
                                    <td class="close-td first-row"><i class="ti-close"></i></td>
                                </tr>
                                <tr>
                                    <td class="cart-pic"><img src="{{ asset('assets/img/cart-page/product-2.jpg') }}" alt=""></td>
                                    <td class="cart-title">
                                        <h5>Xiaomi Redmi Note 14</h5>
                                    </td>
                                    <td class="p-price">Rp2.799.000</td>
                                    <td class="qua-col">
                                        <div class="quantity">
                                            <div class="pro-qty">
                                                <input type="text" value="1">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="total-price">Rp2.799.000</td>
                                    <td class="close-td"><i class="ti-close"></i></td>
                                </tr>
                                <tr>
                                    <td class="cart-pic"><img src="{{ asset('assets/img/cart-page/product-3.jpg') }}" alt=""></td>
                                    <td class="cart-title">
                                        <h5>Apple AirPods 4</h5>
                                    </td>
                                    <td class="p-price">Rp2.499.000</td>
                                    <td class="qua-col">
                                        <div class="quantity">
                                            <div class="pro-qty">
                                                <input type="text" value="1">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="total-price">Rp2.499.000</td>
                                    <td class="close-td"><i class="ti-close"></i></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="cart-buttons">
                                <a href="{{ route('Product') }}" class="primary-btn continue-shop">Lanjut Belanja</a>
                                <a href="{{ route('ShoppingCart') }}" class="primary-btn up-cart">Perbarui Keranjang</a>
                            </div>
                            <div class="discount-coupon">
                                <h6>Kode Diskon</h6>
                                <form action="#" class="coupon-form">
                                    <input type="text" placeholder="Masukkan kode promo">
                                    <button type="submit" class="site-btn coupon-btn">Gunakan</button>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-4 offset-lg-4">
                            <div class="proceed-checkout">
                                <ul>
                                    <li class="subtotal">Subtotal <span>Rp10.797.000</span></li>
                                    <li class="cart-total">Total <span>Rp10.797.000</span></li>
                                </ul>
                                <a href="{{ route('Checkout') }}" class="proceed-btn">LANJUT KE PEMBAYARAN</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection