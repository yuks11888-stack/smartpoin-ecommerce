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
                    <form id="form-filter" action="{{ route('Product') }}" method="GET">
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        <input type="hidden" name="cari" value="{{ request('cari') }}">
                    <div class="filter-widget">
                        <h4 class="fw-title">Merek</h4>
                        <div class="fw-brand-check">
                            @foreach (['Samsung', 'Apple', 'Xiaomi', 'ASUS'] as $merek)
                            <div class="bc-item">
                                <label for="bc-{{ $merek }}">
                                    {{ $merek }}
                                    <input type="checkbox" id="bc-{{ $merek }}" name="brand[]" value="{{ $merek }}" {{ in_array($merek, request('brand', [])) ? 'checked' : '' }}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="filter-widget">
                        <h4 class="fw-title">Harga</h4>
                        <div class="filter-range-wrap">
                            <div class="range-slider">
                                <div class="price-input">
                                    <input type="text" id="minamount" name="min">
                                    <input type="text" id="maxamount" name="max">
                                </div>
                            </div>
                            <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content"
                                data-min="0" data-max="50000000">
                                <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                                <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                            </div>
                        </div>
                        <button type="submit" class="filter-btn" style="border:none;">Filter</button>
                    </div>
                </form>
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
                            <a href="{{ route('Product', ['cari' => 'Smartphone']) }}">Smartphone</a>
                            <a href="{{ route('Product', ['cari' => 'Laptop']) }}">Laptop</a>
                            <a href="{{ route('Product', ['cari' => 'Tablet']) }}">Tablet</a>
                            <a href="{{ route('Product', ['cari' => 'Smartwatch']) }}">Smartwatch</a>
                            <a href="{{ route('Product', ['cari' => 'Headphone']) }}">Headphone</a>
                            <a href="{{ route('Product', ['cari' => 'Powerbank']) }}">Powerbank</a>
                            <a href="{{ route('Product', ['cari' => 'Charger']) }}">Charger</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="product-show-option">
                        <div class="row">
                            <div class="col-lg-7 col-md-7">
                                <div class="select-option">
                                    <select class="sorting" name="urut" form="form-filter" onchange="this.form.submit()">
                                        <option value="">Urutkan Produk</option>
                                        <option value="termurah" {{ request('urut') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                                        <option value="termahal" {{ request('urut') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                                    </select>
                                    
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
                             @foreach ($products as $product)
                            <div class="col-lg-4 col-sm-6">
                                <div class="product-item">
                                    <div class="pi-pic">
                                        <img src="{{ asset('storage/produk/' . $product->gambar) }}" alt="">
                                        <div class="sale pp-sale">Diskon</div>
                                        <div class="icon">
                                            <i class="icon_heart_alt"></i>
                                        </div>
                                        <ul>
                                            <li class="w-icon active"><a href="{{ route('KeranjangTambah', $product->id) }}"><i class="icon_bag_alt"></i></a></li>
                                            <li class="quick-view"><a href="{{ route('Productdetail', $product->id) }}">+ Lihat Detail</a></li>
                                            <li class="w-icon"><a href="{{ route('Product') }}"><i class="fa fa-random"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="pi-text">
                                        <div class="catagory-name">{{ $product->kategori }}</div>
                                        <a href="{{ route('Productdetail', $product->id) }}">
                                            <h5>{{ $product->nama }}</h5>
                                        </a>
                                        <div class="product-price">
                                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                    </div>
                    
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