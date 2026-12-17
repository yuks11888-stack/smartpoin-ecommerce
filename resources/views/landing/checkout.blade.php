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

<!-- Checkout Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <form action="{{ route('CheckoutStore') }}" method="POST" class="checkout-form">
            @csrf

            <div class="row">
                <div class="col-lg-6">
                    <div class="checkout-content">
                        <a href="{{ route('Login') }}" class="content-btn">Klik di sini untuk login</a>
                    </div>

                    <h4>Informasi Pengiriman</h4>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label>Nama Depan<span>*</span></label>
                                <input type="text" class="form-control @error('nama_depan') is-invalid @enderror"
                                    name="nama_depan" value="{{ old('nama_depan') }}">

                                @error('nama_depan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label>Nama Belakang<span>*</span></label>
                                <input type="text" class="form-control @error('nama_belakang') is-invalid @enderror"
                                    name="nama_belakang" value="{{ old('nama_belakang') }}">

                                @error('nama_belakang')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label>Nama Perusahaan (Opsional)</label>
                                <input type="text" class="form-control @error('nama_perusahaan') is-invalid @enderror"
                                    name="nama_perusahaan" value="{{ old('nama_perusahaan') }}">

                                @error('nama_perusahaan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label>Negara<span>*</span></label>
                                <input type="text" class="form-control @error('negara') is-invalid @enderror"
                                    name="negara" value="{{ old('negara', 'Indonesia') }}">

                                @error('negara')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label>Alamat Lengkap<span>*</span></label>
                                <textarea class="form-control @error('alamat_lengkap') is-invalid @enderror"
                                    name="alamat_lengkap" rows="3"
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan">{{ old('alamat_lengkap') }}</textarea>

                                @error('alamat_lengkap')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label>Kode Pos (Opsional)</label>
                                <input type="text" class="form-control @error('kode_pos') is-invalid @enderror"
                                    name="kode_pos" value="{{ old('kode_pos') }}">

                                @error('kode_pos')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label>Kota / Kabupaten<span>*</span></label>
                                <input type="text" class="form-control @error('kota') is-invalid @enderror"
                                    name="kota" value="{{ old('kota') }}">

                                @error('kota')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label>Alamat Email<span>*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}">

                                @error('email')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label>Nomor Telepon<span>*</span></label>
                                <input type="text" class="form-control @error('nomor_telepon') is-invalid @enderror"
                                    name="nomor_telepon" value="{{ old('nomor_telepon') }}">

                                @error('nomor_telepon')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="create-item">
                                <label for="acc-create">
                                    Buat akun baru?
                                    <input type="checkbox" id="acc-create" name="buat_akun" value="1"
                                        {{ old('buat_akun') ? 'checked' : '' }}>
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

                                @forelse ($keranjang as $id => $item)
                                <li class="fw-normal">
                                    {{ $item['nama'] }} x {{ $item['jumlah'] }}
                                    <span>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                                </li>
                                @empty
                                <li class="fw-normal">Keranjang masih kosong</li>
                                @endforelse

                                <li class="fw-normal">Subtotal <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></li>
                                <li class="total-price">Total <span>Rp {{ number_format($total, 0, ',', '.') }}</span></li>
                            </ul>

                            <div class="payment-check">
                                <h5 class="mb-3">Pilih Metode Pembayaran</h5>

                                <div class="pc-item">
                                    <label for="pay-gopay">
                                        GoPay
                                        <input type="radio" id="pay-gopay" name="metode_pembayaran" value="gopay"
                                            {{ old('metode_pembayaran') == 'gopay' ? 'checked' : '' }} required>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-dana">
                                        DANA
                                        <input type="radio" id="pay-dana" name="metode_pembayaran" value="dana"
                                            {{ old('metode_pembayaran') == 'dana' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-ovo">
                                        OVO
                                        <input type="radio" id="pay-ovo" name="metode_pembayaran" value="ovo"
                                            {{ old('metode_pembayaran') == 'ovo' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-shopeepay">
                                        ShopeePay
                                        <input type="radio" id="pay-shopeepay" name="metode_pembayaran" value="shopeepay"
                                            {{ old('metode_pembayaran') == 'shopeepay' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-qris">
                                        QRIS
                                        <input type="radio" id="pay-qris" name="metode_pembayaran" value="other_qris"
                                            {{ old('metode_pembayaran') == 'other_qris' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <hr>

                                <h6 class="mb-3">Virtual Account</h6>

                                <div class="pc-item">
                                    <label for="pay-bca">
                                        BCA Virtual Account
                                        <input type="radio" id="pay-bca" name="metode_pembayaran" value="bca_va"
                                            {{ old('metode_pembayaran') == 'bca_va' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-bni">
                                        BNI Virtual Account
                                        <input type="radio" id="pay-bni" name="metode_pembayaran" value="bni_va"
                                            {{ old('metode_pembayaran') == 'bni_va' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-bri">
                                        BRI Virtual Account
                                        <input type="radio" id="pay-bri" name="metode_pembayaran" value="bri_va"
                                            {{ old('metode_pembayaran') == 'bri_va' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-mandiri">
                                        Mandiri Bill Payment
                                        <input type="radio" id="pay-mandiri" name="metode_pembayaran" value="echannel"
                                            {{ old('metode_pembayaran') == 'echannel' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                <div class="pc-item">
                                    <label for="pay-seabank">
                                        SeaBank Virtual Account
                                        <input type="radio" id="pay-seabank" name="metode_pembayaran" value="seabank_va"
                                            {{ old('metode_pembayaran') == 'seabank_va' ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                @error('metode_pembayaran')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                            @endif

                            <div class="order-btn">
                                <button type="submit" class="site-btn place-btn" id="checkout-button">Buat Pesanan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- Checkout Section End -->
<script>
    document.querySelector('.checkout-form').addEventListener('submit', function() {
        const button = document.getElementById('checkout-button');

        button.disabled = true;
        button.innerText = 'Memproses Pesanan...';
    });
</script>
@endsection