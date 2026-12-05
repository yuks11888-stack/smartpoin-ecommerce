@extends('landing.layouts.app')
@section('content')
<!-- Breadcrumb Section Begin -->
    <div class="breacrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <a href="{{ route('Home') }}"><i class="fa fa-home"></i> Home</a>
                        <span>Blog</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section Begin -->

    <!-- Blog Section Begin -->
    <section class="blog-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1">
                    <div class="blog-sidebar">
                        <div class="search-form">
                            <h4>Cari Artikel</h4>
                            <form action="#">
                                <input type="text" placeholder="Cari artikel . . .">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="blog-catagory">
                            <h4>Kategori</h4>
                            <ul>
                                <li><a href="{{ route('Blog') }}">Smartphone</a></li>
                                <li><a href="{{ route('Blog') }}">Laptop & Komputer</a></li>
                                <li><a href="{{ route('Blog') }}">Tips Teknologi</a></li>
                                <li><a href="{{ route('Blog') }}">Aksesori Gadget</a></li>
                            </ul>
                        </div>
                        <div class="recent-post">
                            <h4>Artikel Terbaru</h4>
                            <div class="recent-blog">
                                <a href="{{ route('BlogDetails') }}" class="rb-item">
                                    <div class="rb-pic">
                                        <img src="{{ asset('assets/img/blog/recent-1.jpg') }}" alt="">
                                    </div>
                                    <div class="rb-text">
                                        <h6>Tips Memilih Smartphone Sesuai Kebutuhan</h6>
                                        <p>Smartphone <span>- November 20, 2026</span></p>
                                    </div>
                                </a>
                                <a href="{{ route('BlogDetails') }}" class="rb-item">
                                    <div class="rb-pic">
                                        <img src="{{ asset('assets/img/blog/recent-2.jpg') }}" alt="">
                                    </div>
                                    <div class="rb-text">
                                        <h6>Rekomendasi Laptop untuk Produktivitas</h6>
                                        <p>Laptop <span>- November 18, 2026</span></p>
                                    </div>
                                </a>
                                <a href="{{ route('BlogDetails') }}" class="rb-item">
                                    <div class="rb-pic">
                                        <img src="{{ asset('assets/img/blog/recent-3.jpg') }}" alt="">
                                    </div>
                                    <div class="rb-text">
                                        <h6>Cara Merawat Baterai Gadget agar Awet</h6>
                                        <p>Tips Teknologi <span>- November 15, 2026</span></p>
                                    </div>
                                </a>
                                <a href="{{ route('BlogDetails') }}" class="rb-item">
                                    <div class="rb-pic">
                                        <img src="{{ asset('assets/img/blog/recent-4.jpg') }}" alt="">
                                    </div>
                                    <div class="rb-text">
                                        <h6>Aksesori Gadget yang Wajib Dimiliki</h6>
                                        <p>Aksesori <span>- November 12, 2026</span></p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="blog-tags">
                            <h4>Tag Produk</h4>
                            <div class="tag-item">
                                <a href="{{ route('Product') }}">Smartphone</a>
                                <a href="{{ route('Product') }}">Laptop</a>
                                <a href="{{ route('Product') }}">Tablet</a>
                                <a href="{{ route('Product') }}">Smartwatch</a>
                                <a href="{{ route('Product') }}">TWS</a>
                                <a href="{{ route('Product') }}">Powerbank</a>
                                <a href="{{ route('Product') }}">Speaker</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="row">
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('assets/img/blog/blog-1.jpg') }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails') }}">
                                        <h4>5 Tips Memilih Smartphone Terbaik Sesuai Kebutuhan</h4>
                                    </a>
                                    <p>Smartphone <span>- November 20, 2026</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('assets/img/blog/blog-2.jpg') }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails') }}">
                                        <h4>Rekomendasi Laptop untuk Kuliah, Kerja, dan Gaming</h4>
                                    </a>
                                    <p>Laptop <span>- November 18, 2026</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('assets/img/blog/blog-3.jpg') }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails') }}">
                                        <h4>Perbedaan Tablet dan Laptop, Mana yang Lebih Cocok?</h4>
                                    </a>
                                    <p>Teknologi <span>- November 16, 2026</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('assets/img/blog/blog-4.jpg') }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails') }}">
                                        <h4>Tips Merawat Gadget agar Tetap Awet dan Optimal</h4>
                                    </a>
                                    <p>Tips Teknologi <span>- November 14, 2026</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('assets/img/blog/blog-5.jpg') }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails') }}">
                                        <h4>Rekomendasi TWS dan Headphone untuk Menemani Aktivitas</h4>
                                    </a>
                                    <p>Aksesori Audio <span>- November 12, 2026</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('assets/img/blog/blog-6.jpg') }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails') }}">
                                        <h4>Gadget Terbaru yang Membantu Produktivitas Sehari-hari</h4>
                                    </a>
                                    <p>Teknologi <span>- November 10, 2026</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="loading-more">
                                <i class="icon_loading"></i>
                                <a href="{{ route('Blog') }}">
                                    Lihat Artikel Lainnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection