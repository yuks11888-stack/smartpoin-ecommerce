@extends('landing.layouts.app')
@section('content')
<section class="product-shop spad page-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="filter-widget">
                        <h4 class="fw-title">Kategori</h4>
                        <ul class="filter-catagories">
                            <li><a href="{{ route('Product', ['kategori' => 'Smartphone']) }}">Smartphone</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Laptop & Komputer']) }}">Laptop</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Aksesoris Gadget']) }}">Aksesoris</a></li>
                        </ul>
                    </div>
                    
                    <div class="filter-widget">
                        <h4 class="fw-title">Tags</h4>
                        <div class="fw-tags">
                            <a href="{{ route('Product', ['cari' => 'Smartphone']) }}">Smartphone</a>
                            <a href="{{ route('Product', ['cari' => 'Laptop']) }}">Laptop</a>
                            <a href="{{ route('Product', ['cari' => 'Tablet']) }}">Tablet</a>
                            <a href="{{ route('Product', ['cari' => 'Headphone']) }}">Headphone</a>
                            <a href="{{ route('Product', ['cari' => 'Smartwatch']) }}">Smartwatch</a>
                            <a href="{{ route('Product', ['cari' => 'Powerbank']) }}">Powerbank</a>
                            <a href="{{ route('Product', ['cari' => 'Aksesoris']) }}">Aksesoris</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="product-pic-zoom">
                                <img class="product-big-img" src="{{ asset('storage/produk/' . $product->gambar) }}" alt="">
                                <div class="zoom-icon">
                                    <i class="fa fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="product-thumbs">
                                <div class="product-thumbs-track ps-slider owl-carousel">
                                    <div class="pt active" data-imgbigurl="{{ asset('assets/img/product-single/product-1.jpg') }}"><img
                                            src="{{ asset('assets/img/product-single/product-1.jpg') }}" alt=""></div>
                                    <div class="pt" data-imgbigurl="{{ asset('assets/img/product-single/product-2.jpg') }}"><img
                                            src="{{ asset('assets/img/product-single/product-2.jpg') }}" alt=""></div>
                                    <div class="pt" data-imgbigurl="{{ asset('assets/img/product-single/product-3.jpg') }}"><img
                                            src="{{ asset('assets/img/product-single/product-3.jpg') }}" alt=""></div>
                                    <div class="pt" data-imgbigurl="{{ asset('assets/img/product-single/product-3.jpg') }}"><img
                                            src="{{ asset('assets/img/product-single/product-3.jpg') }}" alt=""></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="product-details">
                                <div class="pd-title">
                                    <span>{{ $product->brand }}</span>
                                    <h3>{{ $product->nama }}</h3>
                                    <a href="#" class="heart-icon"><i class="icon_heart_alt"></i></a>
                                </div>
                                <div class="pd-rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star-o"></i>
                                    <span>(5)</span>
                                </div>
                                <div class="pd-desc">
                                    <p>{{ $product->deskripsi }}</p>
                                    <h4>Rp{{ number_format($product->harga, 0, ',', '.') }}</h4>
                                </div>
                                <div class="pd-color">
                                    <h6>Warna</h6>
                                    <div class="pd-color-choose">
                                        <div class="cc-item">
                                            <input type="radio" id="cc-black">
                                            <label for="cc-black"></label>
                                        </div>
                                        <div class="cc-item">
                                            <input type="radio" id="cc-yellow">
                                            <label for="cc-yellow" class="cc-yellow"></label>
                                        </div>
                                        <div class="cc-item">
                                            <input type="radio" id="cc-violet">
                                            <label for="cc-violet" class="cc-violet"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="pd-size-choose">
                                    <div class="sc-item">
                                        <input type="radio" id="sm-size">
                                        <label for="sm-size">128GB</label>
                                    </div>
                                    <div class="sc-item">
                                        <input type="radio" id="md-size">
                                        <label for="md-size">256GB</label>
                                    </div>
                                    <div class="sc-item">
                                        <input type="radio" id="lg-size">
                                        <label for="lg-size">8GB RAM</label>
                                    </div>
                                    <div class="sc-item">
                                        <input type="radio" id="xl-size">
                                        <label for="xl-size">12GB RAM</label>
                                    </div>
                                </div>
                                <form action="{{ route('KeranjangTambah', $product->id) }}" method="GET">
                                    <div class="quantity">
                                        <div class="pro-qty">
                                            <input type="text" name="jumlah" value="1">
                                        </div>
                                        <button type="submit" class="primary-btn pd-cart" style="border:none;">Tambah ke Keranjang</button>
                                    </div>
                                </form>
                                <ul class="pd-tags">
                                    <li><span>KATEGORI</span>: {{ $product->kategori }}</li>
                                    <li><span>TAGS</span>: {{ $product->tags }}</li>
                                </ul>
                                <div class="pd-share">
                                    <div class="p-code">Sku : SAM-A56-001</div>
                                    <div class="pd-social">
                                        <a href="#"><i class="ti-facebook"></i></a>
                                        <a href="#"><i class="ti-twitter-alt"></i></a>
                                        <a href="#"><i class="ti-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-tab">
                        <div class="tab-item">
                            <ul class="nav" role="tablist">
                                <li>
                                    <a class="active" data-toggle="tab" href="#tab-1" role="tab">DESKRIPSI</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#tab-2" role="tab">SPESIFIKASI</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#tab-3" role="tab">Ulasan Pelanggan (02)</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-item-content">
                            <div class="tab-content">
                                <div class="tab-pane fade-in active" id="tab-1" role="tabpanel">
                                    <div class="product-content">
                                        <div class="row">
                                            <div class="col-lg-7">
                                                <h5>Pengenalan Produk</h5>
                                                <p>{{ $product->deskripsi }}</p>
                                                <h5>Fitur Unggulan</h5>
                                                <p>Smartphone ini dilengkapi konektivitas 5G, kamera berkualitas untuk mengabadikan momen, kapasitas penyimpanan yang memadai, serta baterai yang mendukung penggunaan sehari-hari. Performa perangkat juga dirancang agar tetap responsif untuk berbagai aktivitas.</p>
                                            </div>
                                            <div class="col-lg-5">
                                                <img src="{{ asset('assets/img/product-single/tab-desc.jpg') }}" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab-2" role="tabpanel">
                                    <div class="specification-table">
                                        <table>
                                            <tr>
                                                <td class="p-catagory">Rating Produk</td>
                                                <td>
                                                    <div class="pd-rating">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o"></i>
                                                        <span>(5)</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Harga</td>
                                                <td>
                                                    <div class="p-price">Rp5.499.000</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Keranjang</td>
                                                <td>
                                                    <div class="cart-add">+ tambah ke keranjang</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Ketersediaan</td>
                                                <td>
                                                    <div class="p-stock">22 unit tersedia</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Berat</td>
                                                <td>
                                                    <div class="p-weight">198 gram</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Penyimpanan</td>
                                                <td>
                                                    <div class="p-size">128GB / 256GB</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Warna</td>
                                                <td><span class="cs-color"></span></td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Sku</td>
                                                <td>
                                                    <div class="p-code">SAM-A56-001</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab-3" role="tabpanel">
                                    <div class="customer-review-option">
                                        <h4>2 Ulasan</h4>
                                        <div class="comment-option">
                                            <div class="co-item">
                                                <div class="avatar-pic">
                                                    <img src="{{ asset('assets/img/product-single/avatar-1.png') }}" alt="">
                                                </div>
                                                <div class="avatar-text">
                                                    <div class="at-rating">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o"></i>
                                                    </div>
                                                    <h5>Andi Pratama <span>27 Nov 2026</span></h5>
                                                    <div class="at-reply">Produknya bagus, layar jernih dan performanya lancar!</div>
                                                </div>
                                            </div>
                                            <div class="co-item">
                                                <div class="avatar-pic">
                                                    <img src="{{ asset('assets/img/product-single/avatar-2.png') }}" alt="">
                                                </div>
                                                <div class="avatar-text">
                                                    <div class="at-rating">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o"></i>
                                                    </div>
                                                    <h5>Dina Putri <span>27 Nov 2026</span></h5>
                                                    <div class="at-reply">Pengiriman cepat dan produk diterima dalam kondisi baik.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="personal-rating">
                                            <h6>Penilaian Anda</h6>
                                            <div class="rating">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-o"></i>
                                            </div>
                                        </div>
                                        <div class="leave-comment">
                                            <h4>Tulis Ulasan</h4>
                                            <form action="#" class="comment-form">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <input type="text" placeholder="Nama">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <input type="text" placeholder="Email">
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <textarea placeholder="Tulis ulasan Anda"></textarea>
                                                        <button type="submit" class="site-btn">Kirim Ulasan</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Shop Section End -->

    <!-- Related Products Section End -->
    <div class="related-products spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Produk Terkait</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($terkait as $item)
                <div class="col-lg-3 col-sm-6">
                    <div class="product-item">
                        <div class="pi-pic">
                            <img src="{{ asset('storage/produk/' . $item->gambar) }}" alt="">
                            <ul>
                                <li class="w-icon active"><a href="{{ route('KeranjangTambah', $item->id) }}"><i class="icon_bag_alt"></i></a></li>
                                <li class="quick-view"><a href="{{ route('Productdetail', $item->id) }}">+ Lihat Detail</a></li>
                            </ul>
                        </div>
                        <div class="pi-text">
                            <div class="catagory-name">{{ $item->kategori }}</div>
                            <a href="{{ route('Productdetail', $item->id) }}">
                                <h5>{{ $item->nama }}</h5>
                            </a>
                            <div class="product-price">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Related Products Section End -->

    <!-- Partner Logo Section Begin -->
    <div class="partner-logo">
        <div class="container">
            <div class="logo-carousel owl-carousel">
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('assets/img/logo-carousel/logo-1.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('assets/img/logo-carousel/logo-2.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('assets/img/logo-carousel/logo-3.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('assets/img/logo-carousel/logo-4.png') }}" alt="">
                    </div>
                </div>
                <div class="logo-item">
                    <div class="tablecell-inner">
                        <img src="{{ asset('assets/img/logo-carousel/logo-5.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Partner Logo Section End -->
@endsection