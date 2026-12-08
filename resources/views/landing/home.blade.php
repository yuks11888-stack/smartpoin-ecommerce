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
    <div class="banner-section spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="single-banner">
                        <img src="{{ asset('assets/img/banner-1.png') }}" alt="">
                        <div class="inner-text">
                            <h4>Smartphone</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-banner">
                        <img src="{{ asset('assets/img/banner-2.png') }}" alt="">
                        <div class="inner-text">
                            <h4>Laptop</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-banner">
                        <img src="{{ asset('assets/img/banner-3.png') }}" alt="">
                        <div class="inner-text">
                            <h4>Aksesori</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner Section End -->

    <!-- Women Banner Section Begin -->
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
                            <li class="active">Smartphone</li>
                            <li>Audio</li>
                            <li>Smartwatch</li>
                            <li>Aksesori</li>
                        </ul>
                    </div>
                    <div class="product-slider owl-carousel">
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/product-1.png') }}" alt="">
                                <div class="sale">Sale</div>
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Smartphone</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>Samsung Galaxy A56 5G</h5>
                                </a>
                                <div class="product-price">
                                    Rp5.499.000
                                    <span>Rp6.499.000</span>
                                </div>
                            </div>
                        </div>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/product-2.png') }}"  alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Smartphone</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>Xiaomi Redmi Note 14</h5>
                                </a>
                                <div class="product-price">
                                    Rp2.799.000
                                </div>
                            </div>
                        </div>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/product-3.png') }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Audio</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>Apple AirPods 4</h5>
                                </a>
                                <div class="product-price">
                                    Rp2.499.000
                                </div>
                            </div>
                        </div>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/product-4.png') }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Smartwatch</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>Samsung Galaxy Watch 7</h5>
                                </a>
                                <div class="product-price">
                                    Rp3.499.000
                                </div>
                            </div>
                        </div>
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
                    <h2>Promo Gadget Minggu Ini</h2>
                    <p>Dapatkan penawaran spesial untuk berbagai gadget pilihan. Temukan smartphone, laptop, dan aksesori berkualitas dengan harga menarik.</p>
                    <div class="product-price">
                        Rp5.499.000
                        <span>/ Samsung Galaxy A56 5G</span>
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
                            <li class="active">Smartphone</li>
                            <li>Laptop</li>
                            <li>Audio</li>
                            <li>Aksesori</li>
                        </ul>
                    </div>
                    <div class="product-slider owl-carousel">
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/man-1.jpg') }}" alt="">
                                <div class="sale">Sale</div>
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Smartphone</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>iPhone 16</h5>
                                </a>
                                <div class="product-price">
                                    Rp13.999.000
                                </div>
                            </div>
                        </div>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/man-2.jpg') }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Laptop</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>ASUS Vivobook 14</h5>
                                </a>
                                <div class="product-price">
                                    Rp8.499.000
                                </div>
                            </div>
                        </div>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/man-3.jpg') }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Audio</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>JBL Tune 770NC</h5>
                                </a>
                                <div class="product-price">
                                    Rp1.299.000
                                </div>
                            </div>
                        </div>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="{{ asset('assets/img/products/man-4.jpg') }}" alt="">
                                <div class="icon">
                                    <i class="icon_heart_alt"></i>
                                </div>
                                <ul>
                                    <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                    <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Quick View</a></li>
                                    <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name">Aksesori</div>
                                <a href="{{ route('Productdetail', 1) }}">
                                    <h5>Logitech MX Master 3S</h5>
                                </a>
                                <div class="product-price">
                                    Rp1.499.000
                                </div>
                            </div>
                        </div>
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
                <h5><a href="#">Gadget Store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-2.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Gadget Store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-3.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Gadget Store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-4.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Gadget Store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-5.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Gadget Store</a></h5>
            </div>
        </div>
        <div class="insta-item set-bg" data-setbg="{{ asset('assets/img/insta-6.jpg') }}">
            <div class="inside-text">
                <i class="ti-instagram"></i>
                <h5><a href="#">Gadget Store</a></h5>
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