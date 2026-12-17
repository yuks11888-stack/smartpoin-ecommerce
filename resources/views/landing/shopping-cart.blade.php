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
                    @if (session('sukses'))
                        <div class="alert alert-success">{{ session('sukses') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <form id="form-keranjang" action="{{ route('KeranjangUpdate') }}" method="POST">
                    @csrf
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
                                 @forelse ($keranjang as $id => $item)
                                <tr>
                                    <td class="cart-pic first-row"><img src="{{ asset('storage/produk/' . $item['gambar']) }}" width="150" alt=""></td>
                                    <td class="cart-title first-row">
                                        <h5>{{ $item['nama'] }}</h5>
                                        @if (!empty($item['warna']) || !empty($item['varian']))
                                            <small>{{ $item['warna'] ?? '' }} {{ !empty($item['warna']) && !empty($item['varian']) ? '/' : '' }} {{ $item['varian'] ?? '' }}</small>
                                        @endif
                                    </td>
                                    <td class="p-price first-row">Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td class="qua-col first-row">
                                        <div class="quantity">
                                            <div class="pro-qty">
                                                <input type="text" name="jumlah[{{ $id }}]" value="{{ $item['jumlah'] }}">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="total-price first-row">Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</td>
                                    <td class="close-td first-row"><a href="{{ route('KeranjangHapus', $id) }}"><i class="ti-close"></i></a></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="first-row">Keranjang masih kosong</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </form>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="cart-buttons">
                                <a href="{{ route('Product') }}" class="primary-btn continue-shop">Lanjut Belanja</a>
                                <button type="submit" form="form-keranjang" class="primary-btn up-cart">Perbarui Keranjang</button>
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
                                    <li class="subtotal">Subtotal <span>Rp{{ number_format($total, 0, ',', '.') }}</span></li>
                                    <li class="cart-total">Total <span>Rp{{ number_format($total, 0, ',', '.') }}</span></li>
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