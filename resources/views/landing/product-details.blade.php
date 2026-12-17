@extends('landing.layouts.app')
@section('content')
<style>
    /* label pilihan warna / RAM dibuat selebar tulisannya */
    .product-details .pd-size-choose { margin-bottom: 20px; }
    .product-details .pd-size-choose h6 { margin-bottom: 8px; }
    .product-details .pd-size-choose .sc-item { margin-right: 8px; margin-bottom: 8px; }
    .product-details .pd-size-choose .sc-item label { width: auto; padding: 0 16px; }
</style>
<section class="product-shop spad page-details">
        <div class="container">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <div class="row">
                <div class="col-lg-5">
                    <div class="product-pic-zoom">
                        <img class="product-big-img" src="{{ asset('storage/produk/' . $product->gambar) }}" alt="{{ $product->nama }}">
                        <div class="zoom-icon">
                            <i class="fa fa-search-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="product-details">
                        <div class="pd-title">
                            @if ($product->brand)
                                <span>{{ $product->brand }}</span>
                            @endif
                            <h3>{{ $product->nama }}</h3>
                        </div>
                        <div class="pd-desc">
                            <p>{{ \Illuminate\Support\Str::limit($product->deskripsi, 200) }}</p>
                            <h4>Rp{{ number_format($product->harga, 0, ',', '.') }}</h4>
                        </div>
                        <p class="mb-3">
                            Stok:
                            @if ($product->stok > 0)
                                <strong>{{ $product->stok }} unit tersedia</strong>
                            @else
                                <strong class="text-danger">Habis</strong>
                            @endif
                        </p>
                        @if ($product->stok > 0)
                        <form action="{{ route('KeranjangTambah', $product->id) }}" method="GET">
                            @if (count($product->daftarWarna()) > 0)
                            <div class="pd-size-choose">
                                <h6>Warna</h6>
                                @foreach ($product->daftarWarna() as $warna)
                                <div class="sc-item">
                                    <input type="radio" id="warna-{{ $loop->index }}" name="warna" value="{{ $warna }}" {{ $loop->first ? 'required' : '' }}>
                                    <label for="warna-{{ $loop->index }}">{{ $warna }}</label>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            @if (count($product->daftarVarian()) > 0)
                            <div class="pd-size-choose">
                                <h6>RAM / Penyimpanan</h6>
                                @foreach ($product->daftarVarian() as $varian)
                                <div class="sc-item">
                                    <input type="radio" id="varian-{{ $loop->index }}" name="varian" value="{{ $varian }}" {{ $loop->first ? 'required' : '' }}>
                                    <label for="varian-{{ $loop->index }}">{{ $varian }}</label>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            <div class="quantity">
                                <div class="pro-qty">
                                    <input type="text" name="jumlah" value="1" data-max="{{ $product->stok }}">
                                </div>
                                <button type="submit" class="primary-btn pd-cart" style="border:none;">Tambah ke Keranjang</button>
                            </div>
                        </form>
                        @endif
                        <ul class="pd-tags">
                            <li><span>KATEGORI</span>: <a href="{{ route('Product', ['kategori' => $product->kategori]) }}">{{ $product->kategori }}</a></li>
                            @if ($product->tags)
                                <li><span>TAGS</span>: {{ $product->tags }}</li>
                            @endif
                        </ul>
                        @if ($product->sku)
                        <div class="pd-share">
                            <div class="p-code">Sku : {{ $product->sku }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-tab">
                        <div class="tab-item">
                            <ul class="nav" role="tablist">
                                <li>
                                    <a class="active" data-toggle="tab" href="#tab-1" role="tab">DESKRIPSI</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#tab-2" role="tab">SPESIFIKASI</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-item-content">
                            <div class="tab-content">
                                <div class="tab-pane fade-in active" id="tab-1" role="tabpanel">
                                    <div class="product-content">
                                        <h5>Deskripsi Produk</h5>
                                        <p>{!! nl2br(e($product->deskripsi)) !!}</p>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab-2" role="tabpanel">
                                    <div class="specification-table">
                                        <table>
                                            <tr>
                                                <td class="p-catagory">Kategori</td>
                                                <td>{{ $product->kategori }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Brand</td>
                                                <td>{{ $product->brand ?: '-' }}</td>
                                            </tr>
                                            @if ($product->warna)
                                            <tr>
                                                <td class="p-catagory">Warna</td>
                                                <td>{{ $product->warna }}</td>
                                            </tr>
                                            @endif
                                            @if ($product->varian)
                                            <tr>
                                                <td class="p-catagory">RAM / Penyimpanan</td>
                                                <td>{{ $product->varian }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td class="p-catagory">Vendor</td>
                                                <td>{{ $product->vendor ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Harga</td>
                                                <td>
                                                    <div class="p-price">Rp{{ number_format($product->harga, 0, ',', '.') }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Ketersediaan</td>
                                                <td>
                                                    <div class="p-stock">{{ $product->stok }} unit</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="p-catagory">Sku</td>
                                                <td>{{ $product->sku ?: '-' }}</td>
                                            </tr>
                                        </table>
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