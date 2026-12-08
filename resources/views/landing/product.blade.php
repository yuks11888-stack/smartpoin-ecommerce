@extends('landing.layouts.app')
@section('content')
 <!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="{{ route('Home') }}"></i> Home</a>
                        <span>Shop</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Product Shop Section Begin -->
    <section class="product-shop spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1 produts-sidebar-filter">
                    <div class="filter-widget">
                        <h4 class="fw-title">Kategori</h4>
                        <ul class="filter-catagories">
                            <li><a href="{{ route('Product', ['kategori' => 'Smartphone']) }}">Smartphone</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Laptop & Komputer']) }}">Laptop & Komputer</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Tablet']) }}">Tablet</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Smartwatch']) }}">Smartwatch</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Audio & Headphone']) }}">Audio & Headphone</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Aksesoris Gadget']) }}">Aksesoris Gadget</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Kamera']) }}">Kamera</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Gaming']) }}">Gaming</a></li>
                        </ul>
                    </div>
                    <div class="filter-widget">
                        <h4 class="fw-title">Merek</h4>
                        <div class="fw-brand-check">
                            <div class="bc-item">
                                <label for="bc-calvin">
                                    Samsung
                                    <input type="checkbox" id="bc-calvin">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="bc-item">
                                <label for="bc-diesel">
                                    Apple
                                    <input type="checkbox" id="bc-diesel">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="bc-item">
                                <label for="bc-polo">
                                    Xiaomi
                                    <input type="checkbox" id="bc-polo">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="bc-item">
                                <label for="bc-tommy">
                                    ASUS
                                    <input type="checkbox" id="bc-tommy">
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="filter-widget">
                        <h4 class="fw-title">Harga</h4>
                        <div class="filter-range-wrap">
                            <div class="range-slider">
                                <div class="price-input">
                                    <input type="text" id="minamount">
                                    <input type="text" id="maxamount">
                                </div>
                            </div>
                            <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content"
                                data-min="500000" data-max="30000000">
                                <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                            </div>
                        </div>
                        <a href="{{ route('Product') }}" class="filter-btn">Filter</a>
                    </div>
                    <div class="filter-widget">
                        <h4 class="fw-title">Warna</h4>
                        <div class="fw-color-choose">
                            <div class="cs-item">
                                <input type="radio" id="cs-black">
                                <label class="cs-black" for="cs-black">Black</label>
                            </div>
                            <div class="cs-item">
                                <input type="radio" id="cs-violet">
                                <label class="cs-violet" for="cs-violet">Purple</label>
                            </div>
                            <div class="cs-item">
                                <input type="radio" id="cs-blue">
                                <label class="cs-blue" for="cs-blue">Blue</label>
                            </div>
                            <div class="cs-item">
                                <input type="radio" id="cs-yellow">
                                <label class="cs-yellow" for="cs-yellow">Yellow</label>
                            </div>
                            <div class="cs-item">
                                <input type="radio" id="cs-red">
                                <label class="cs-red" for="cs-red">Red</label>
                            </div>
                            <div class="cs-item">
                                <input type="radio" id="cs-green">
                                <label class="cs-green" for="cs-green">Green</label>
                            </div>
                        </div>
                    </div>
                    <div class="filter-widget">
                        <h4 class="fw-title">Kapasitas</h4>
                        <div class="fw-size-choose">
                            <div class="sc-item">
                                <input type="radio" id="s-size">
                                <label for="s-size">64GB</label>
                            </div>
                            <div class="sc-item">
                                <input type="radio" id="m-size">
                                <label for="m-size">128GB</label>
                            </div>
                            <div class="sc-item">
                                <input type="radio" id="l-size">
                                <label for="l-size">256GB</label>
                            </div>
                            <div class="sc-item">
                                <input type="radio" id="xs-size">
                                <label for="xs-size">512GB</label>
                            </div>
                        </div>
                    </div>
                    <div class="filter-widget">
                        <h4 class="fw-title">Tags</h4>
                        <div class="fw-tags">
                            <a href="{{ route('Product') }}">Smartphone</a>
                            <a href="{{ route('Product') }}">Laptop</a>
                            <a href="{{ route('Product') }}">Tablet</a>
                            <a href="{{ route('Product') }}">Smartwatch</a>
                            <a href="{{ route('Product') }}">Headphone</a>
                            <a href="{{ route('Product') }}">Powerbank</a>
                            <a href="{{ route('Product') }}">Charger</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="product-show-option">
                        <div class="row">
                            <div class="col-lg-7 col-md-7">
                                <div class="select-option">
                                    <select class="sorting">
                                        <option value="">Urutkan Produk</option>
                                    </select>
                                    <select class="p-show">
                                        <option value="">Tampilkan:</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 text-right">
                                <p>Menampilkan {{ $products->count() }} Produk</p>
                            </div>
                        </div>
                    </div>
                    <div class="product-list">
                        <div class="row">
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-1.jpg') }}" alt="">
                                        <div class="sale pp-sale">Diskon</div>
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Smartphone</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>Samsung Galaxy A55 5G</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp5.499.000
                                            <span>Rp5.999.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-2.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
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
                                            <span>Rp8.999.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-3.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Tablet</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>Samsung Galaxy Tab S9 FE</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp6.499.000
                                            <span>Rp6.999.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-4.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Smartwatch</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>Apple Watch SE</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp3.499.000
                                            <span>Rp3.999.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-5.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Audio</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>Samsung Galaxy Buds FE</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp1.099.000
                                            <span>Rp1.299.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-6.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Aksesoris</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>Logitech Wireless Mouse</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp299.000
                                            <span>Rp349.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-7.jpg') }}" alt="">
                                        <div class="sale pp-sale">Diskon</div>
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Powerbank</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>Anker PowerCore 20.000mAh</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp499.000
                                            <span>Rp599.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-8.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Smartphone</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>iPhone 15 128GB</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp12.499.000
                                            <span>Rp13.499.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('assets/img/products/product-9.jpg') }}" alt="">
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('ShoppingCart') }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', 1) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">Audio</div>
                                        <a href="{{ route('Productdetail', 1) }}">
                                            <h5>JBL Tune 510BT</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp599.000
                                            <span>Rp699.000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="loading-more">
                        <i class="icon_loading"></i>
                        <a href="{{ route('Product') }}">
                            Muat Produk Lainnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection