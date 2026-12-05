@extends('landing.layouts.app')
@section('content')
 <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                        <span>FAQs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Faq Section Begin -->
    <div class="faq-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="faq-accordin">
                        <div class="accordion" id="accordionExample">
                            <div class="card">
                                <div class="card-heading active">
                                    <a class="active" data-toggle="collapse" data-target="#collapseOne">
                                        Bagaimana Cara Melakukan Pemesanan Produk?
                                    </a>
                                </div>
                                <div id="collapseOne" class="collapse show" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <p>Untuk melakukan pemesanan, pilih produk gadget yang Anda inginkan, kemudian tambahkan ke keranjang belanja. Setelah itu, lanjutkan ke halaman checkout, lengkapi informasi pengiriman, dan pilih metode pembayaran yang tersedia. Pastikan pesanan Anda sudah sesuai sebelum menyelesaikan transaksi.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-heading">
                                    <a data-toggle="collapse" data-target="#collapseTwo">
                                        Apakah Produk yang Dijual Bergaransi?
                                    </a>
                                </div>
                                <div id="collapseTwo" class="collapse" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <p>Ya, produk tertentu dilengkapi dengan garansi resmi dari masing-masing merek atau produsen. Masa berlaku dan ketentuan garansi dapat berbeda untuk setiap produk. Silakan periksa informasi garansi pada detail produk atau hubungi layanan pelanggan kami untuk informasi lebih lanjut.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-heading">
                                    <a data-toggle="collapse" data-target="#collapseThree">
                                        Bagaimana Cara Menghubungi Layanan Pelanggan?
                                    </a>
                                </div>
                                <div id="collapseThree" class="collapse" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <p>Anda dapat menghubungi layanan pelanggan melalui halaman Contact Us yang tersedia di website kami. Silakan kirimkan pertanyaan, keluhan, atau informasi terkait pesanan Anda. Tim kami akan membantu memberikan informasi dan solusi sesuai kebutuhan Anda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection