@extends('landing.layouts.app')
@section('content')
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                    <span>Pembayaran</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Payment Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="place-order">
                    <h4 class="text-center">Detail Pesanan dan Pembayaran</h4>

                    @php
                    $daftarMetode = [
                    'gopay' => 'GoPay',
                    'dana' => 'DANA',
                    'shopeepay' => 'ShopeePay',
                    'other_qris' => 'QRIS',
                    'bca_va' => 'BCA Virtual Account',
                    'bni_va' => 'BNI Virtual Account',
                    'bri_va' => 'BRI Virtual Account',
                    'echannel' => 'Mandiri Bill Payment',
                    'ewallet_qris' => 'QRIS',
                    ];

                    $namaMetode = $daftarMetode[$payment->metode_pembayaran]
                    ?? $payment->metode_pembayaran;
                    @endphp

                    <div class="order-total">
                        <h5 class="mb-3">Informasi Pesanan</h5>

                        <ul class="order-table">
                            <li>Nomor Pesanan
                                <span>{{ $order->nomor_pesanan }}</span>
                            </li>
                            <li>Nama Penerima
                                <span>{{ $order->nama_depan }} {{ $order->nama_belakang }}</span>
                            </li>
                            <li>Email
                                <span>{{ $order->email }}</span>
                            </li>
                            <li>Nomor Telepon
                                <span>{{ $order->nomor_telepon }}</span>
                            </li>
                            <li>Alamat Pengiriman
                                <span>
                                    {{ $order->alamat_lengkap }},
                                    {{ $order->kota }},
                                    {{ $order->negara }}
                                    {{ $order->kode_pos }}
                                </span>
                            </li>
                        </ul>

                        <h5 class="mt-4 mb-3">Produk yang Dipesan</h5>

                        <ul class="order-table">
                            <li>Produk <span>Subtotal</span></li>

                            @forelse ($order->orderItems as $item)
                            <li class="fw-normal">
                                {{ $item->product?->nama ?? $item->product?->nama_produk ?? 'Produk' }}
                                x {{ $item->jumlah }}
                                @if ($item->warna || $item->varian)
                                    <br><small>{{ $item->warna }} {{ $item->warna && $item->varian ? '/' : '' }} {{ $item->varian }}</small>
                                @endif
                                <span>
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </li>
                            @empty
                            <li class="fw-normal">Tidak ada detail produk.</li>
                            @endforelse

                            <li class="fw-normal">
                                Subtotal
                                <span>
                                    Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                </span>
                            </li>

                            <li class="total-price">
                                Total
                                <span>
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </li>
                        </ul>

                        <h5 class="mt-4 mb-3">Informasi Pembayaran</h5>

                        <ul class="order-table">
                            <li>Metode Pembayaran
                                <span>{{ $namaMetode }}</span>
                            </li>

                            <li>Total Pembayaran
                                <span>
                                    Rp {{ number_format($payment->jumlah, 0, ',', '.') }}
                                </span>
                            </li>

                            <li>Status Pembayaran
                                <span id="status-pembayaran">{{ $order->status_pembayaran }}</span>
                            </li>
                        </ul>

                        <div class="text-center mt-4">
                            @if ($payment->snap_token && $order->status_pembayaran == 'Pending')
                            <h5>Lanjutkan Pembayaran</h5>

                            <div class="my-4">
                                <button type="button" id="pay-button" class="site-btn"
                                    data-token="{{ $payment->snap_token }}">
                                    Bayar Sekarang
                                </button>
                            </div>

                            <p class="mt-3">
                                Silakan lanjutkan pembayaran menggunakan {{ $namaMetode }}.
                            </p>

                            @elseif ($order->status_pembayaran == 'Berhasil')
                            <div class="alert alert-success">
                                Pembayaran sudah berhasil.
                            </div>

                            @else
                            <div class="alert alert-warning">
                                @if (in_array($order->status_pembayaran, ['Kedaluwarsa', 'Dibatalkan', 'Ditolak']))
                                    Pembayaran pesanan ini {{ strtolower($order->status_pembayaran) }}.
                                    Silakan pilih produknya lagi dan lakukan checkout ulang.
                                @else
                                    Pembayaran berstatus {{ $order->status_pembayaran }}.
                                @endif
                            </div>
                            <a href="{{ route('Product') }}" class="site-btn">Belanja Lagi</a>
                            @endif

                            <p class="text-muted mt-3">
                                Pesanan: {{ $order->nomor_pesanan }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Payment Section End -->

@if ($payment->snap_token && $order->status_pembayaran == 'Pending')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('services.midtrans.client_key') }}">
</script>

<script>
    function cekStatus() {
        fetch("{{ route('PaymentCheckStatus') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ order_id: {{ $order->id }} })
        }).then(function(res) {
            return res.json();
        }).then(function(data) {
            if (!data.success) {
                alert('Status pembayaran belum bisa diperbarui: ' + data.message);
            }
        }).catch(function() {
            alert('Status pembayaran belum bisa diperbarui.');
        }).finally(function() {
            window.location.href = "{{ route('DetailOrder', $order->id) }}";
        });
    }

    document.getElementById('pay-button').addEventListener('click', function() {
        snap.pay(this.dataset.token, {
            onSuccess: function() {
                document.getElementById('status-pembayaran').innerText =
                    'Pembayaran diterima, memeriksa status...';
                cekStatus();
            },
            onPending: function() {
                document.getElementById('status-pembayaran').innerText = 'Pending';
                cekStatus();
            },
            onError: function() {
                alert('Pembayaran gagal. Silakan coba kembali.');
            }
        });
    });
</script>
@endif

@endsection