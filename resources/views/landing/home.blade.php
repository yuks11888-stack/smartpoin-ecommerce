@extends('landing.layouts.app')
@section('content')
 <section class="hero-section">
        <div class="hero-items owl-carousel">
            <div class="single-hero-items set-bg" data-setbg="{{ asset('assets/img/hero-1.png') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <span>Smartphone Pilihan</span>
                            <h1>Samsung Galaxy A56 5G</h1>
                            <p>Nikmati pengalaman menggunakan smartphone dengan layar Super AMOLED, kamera berkualitas, dan performa yang mendukung aktivitas sehari-hari.</p>
                            <a href="{{ route('Product') }}" class="primary-btn">Belanja Sekarang</a>
                        </div>
                    </div>
                    <div class="off-card">
                        <h2>Diskon <span>50%</span></h2>
                    </div>
                </div>
            </div>
            <div class="single-hero-items set-bg" data-setbg="{{ asset('assets/img/hero-2.png') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <span>Laptop Pilihan</span>
                            <h1>ASUS Vivobook 14</h1>
                            <p>Temukan laptop dengan desain praktis dan performa andal untuk mendukung kebutuhan kuliah, pekerjaan, maupun hiburan.</p>
                            <a href="{{ route('Product') }}" class="primary-btn">Belanja Sekarang</a>
                        </div>
                    </div>
                    <div class="off-card">
                        <h2>Diskon <span>50%</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

<!-- Banner Section Begin -->
    <style>
        .kat-pill {
            padding: 12px 36px;
            background: var(--warna);
            color: #ffffff !important;
            border: 2px solid var(--warna);
            font-size: 18px;
            font-weight: 700;
            border-radius: 999px;
            text-decoration: none !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        .kat-pill:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.25);
        }
        .kat-pill:active {
            transform: scale(0.95);
            background: #ffffff;
            color: var(--warna) !important;
            box-shadow: none;
        }
    </style>
    <div class="banner-section spad">
        <div class="container-fluid">
            @php
                $kategoriBanner = [
                    'Smartphone'        => '#000000ff',
                    'Laptop & Komputer' => '#000000ff',
                    'Tablet'            => '#000000ff',
                    'Smartwatch'        => '#000000ff',
                    'Audio & Headphone' => '#000000ff',
                    'Aksesoris Gadget'  => '#000000ff',
                    'Kamera'            => '#000000ff',
                    'Gaming'            => '#000000ff',
                ];
            @endphp
            <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 16px;">
                @foreach ($kategoriBanner as $nama => $warna)
                    <a href="{{ route('Product', ['kategori' => $nama]) }}" class="kat-pill" style="--warna: {{ $warna }};">
                        {{ $nama }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Banner Section End -->

    <!-- Women Banner Section Begin -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        .filter-control ul li.judul-produk {
            font-family: 'Poppins', 'Muli', sans-serif;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #171717;
            cursor: default;
            padding-bottom: 8px;
        }
        .filter-control ul li.judul-produk:before {
            height: 4px;
            bottom: 0;
            width: 60%;
            left: 20%;
            background: #e7ab3c;
            border-radius: 999px;
            opacity: 1;
        }
    </style>
    <section class="women-banner spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <div class="product-large set-bg" data-setbg="{{ asset('assets/img/products/women-large.jpg') }}">
                        <h2>Gadget Terbaru</h2>
                        <a href="{{ route('Product') }}">Lihat Produk</a>
                    </div>
                </div>
                <div class="col-lg-8 offset-lg-1">
                    <div class="filter-control">
                        <ul>
                            <li class="active judul-produk">Produk Terbaru</li>
                        </ul>
                    </div>
                    <div class="product-slider owl-carousel">
                        @foreach ($produkTerbaru as $produk)
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('storage/produk/' . $produk->gambar) }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('KeranjangTambah', $produk->id) }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', $produk->id) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">{{ $produk->kategori }}</div>
                                <a href="{{ route('Productdetail', $produk->id) }}">
                                    <h5>{{ $produk->nama }}</h5>
                                </a>
                                <div class="product-price">
                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Women Banner Section End -->

    <!-- Promo Gadget Minggu Ini Section Begin-->
    <section class="deal-of-week set-bg spad" data-setbg="{{ asset('assets/img/time-bg.jpg') }}">
        <div class="container">
            <div class="col-lg-6 text-center">
                <div class="section-title">
                    <h2>⛄Promo Winter Sale Gadget</h2>
                    <p>Dapatkan penawaran spesial untuk berbagai di Musim Dingin ini. Temukan smartphone, laptop, dan aksesori berkualitas dengan harga menarik.</p>
                    <div class="product-price">
                        Rp8.499.000
                        <span>/ ROG strix G18</span>
                    </div>
                </div>
                <div class="countdown-timer" id="countdown">
                    <div class="cd-item">
                        <span>56</span>
                        <p>Days</p>
                    </div>
                    <div class="cd-item">
                        <span>12</span>
                        <p>Hrs</p>
                    </div>
                    <div class="cd-item">
                        <span>40</span>
                        <p>Mins</p>
                    </div>
                    <div class="cd-item">
                        <span>52</span>
                        <p>Secs</p>
                    </div>
                </div>
                <a href="{{ route('Product') }}" class="primary-btn">Belanja Sekarang</a>
            </div>
        </div>
    </section>
    <!-- Promo Gadget Minggu Ini Section End -->

    <!-- Man Banner Section Begin -->
    <section class="man-banner spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="filter-control">
                        <ul>
                           <li class="active judul-produk">Beli Sekarang!!</li>
                        </ul>
                    </div>
                    <div class="product-slider owl-carousel">
                        @foreach ($produkPilihan as $produk)
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('storage/produk/' . $produk->gambar) }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('KeranjangTambah', $produk->id) }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', $produk->id) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">{{ $produk->kategori }}</div>
                                <a href="{{ route('Productdetail', $produk->id) }}">
                                    <h5>{{ $produk->nama }}</h5>
                                </a>
                                <div class="product-price">
                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <div class="product-large set-bg m-large" data-setbg="{{ asset('assets/img/products/man-large.jpg') }}">
                        <h2>Perangkat Gadget</h2>
                        <a href="{{ route('Product') }}">Lihat Produk</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Man Banner Section End -->

    <!-- Instagram Section Begin -->
    <div class="instagram-photo">
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-1.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Smart Poin</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-2.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Smart Poin</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-3.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Smart Poin</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-4.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Smart Poin</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-5.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Smart Poin</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-6.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Smart Poin</a></h5>
            </div>
        </div>
    </div>
    <!-- Instagram Section End -->

    <!-- Latest Blog Section Begin -->
    <section class="latest-blog spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Info & Tips Teknologi</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-latest-blog">
                        <img src="{{ asset('assets/img/latest-1.jpg') }}" alt="">
                        <div class="latest-text">
                            <div class="tag-list">
                                <div class="tag-item">
                                    <i class="fa fa-calendar-o"></i>
                                    20 Nov 2026
                                </div>
                                <div class="tag-item">
                                    <i class="fa fa-comment-o"></i>
                                    5
                                </div>
                            </div>
                            <a href="{{ route('BlogDetails') }}">
                                <h4>Tips Memilih Smartphone untuk Kebutuhan Sehari-hari</h4>
                            </a>
                            <p>Kenali kapasitas baterai, kualitas kamera, performa, dan penyimpanan sebelum memilih smartphone yang sesuai dengan kebutuhanmu.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-latest-blog">
                        <img src="{{ asset('assets/img/latest-2.jpg') }}" alt="">
                        <div class="latest-text">
                            <div class="tag-list">
                                <div class="tag-item">
                                    <i class="fa fa-calendar-o"></i>
                                    20 Nov 2026
                                </div>
                                <div class="tag-item">
                                    <i class="fa fa-comment-o"></i>
                                    5
                                </div>
                            </div>
                            <a href="{{ route('BlogDetails') }}">
                                <h4>Rekomendasi Laptop untuk Kuliah dan Pekerjaan</h4>
                            </a>
                            <p>Pilih laptop dengan spesifikasi yang sesuai agar aktivitas belajar, bekerja, dan menjalankan berbagai aplikasi menjadi lebih nyaman.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-latest-blog">
                        <img src="{{ asset('assets/img/latest-3.jpg') }}" alt="">
                        <div class="latest-text">
                            <div class="tag-list">
                                <div class="tag-item">
                                    <i class="fa fa-calendar-o"></i>
                                    20 Nov 2026
                                </div>
                                <div class="tag-item">
                                    <i class="fa fa-comment-o"></i>
                                    5
                                </div>
                            </div>
                            <a href="{{ route('BlogDetails') }}">
                                <h4>Aksesori Gadget untuk Menunjang Produktivitas</h4>
                            </a>
                            <p>Headphone, mouse wireless, dan aksesori lainnya dapat membantu membuat aktivitas bekerja maupun menikmati hiburan lebih praktis.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="benefit-items">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="single-benefit">
                            <div class="sb-icon">
                                <img src="{{ asset('assets/img/icon-1.png') }}" alt="">
                            </div>
                            <div class="sb-text">
                                <h6>Gratis Ongkir</h6>
                                <p>Untuk pembelian sesuai ketentuan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-benefit">
                            <div class="sb-icon">
                                <img src="{{ asset('assets/img/icon-2.png') }}" alt="">
                            </div>
                            <div class="sb-text">
                                <h6>Pengiriman Tepat Waktu</h6>
                                <p>Pesanan dikirim dengan aman</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-benefit">
                            <div class="sb-icon">
                                <img src="{{ asset('assets/img/icon-1.png') }}" alt="">
                            </div>
                            <div class="sb-text">
                                <h6>Pembayaran Aman</h6>
                                <p>Transaksi lebih nyaman dan aman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection