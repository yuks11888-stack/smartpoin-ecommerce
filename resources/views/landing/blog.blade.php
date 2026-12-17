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
                            <form action="{{ route('Blog') }}" method="GET">
                                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari artikel . . .">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="blog-catagory">
                            <h4>Kategori</h4>
                            <ul>
                                <li><a href="{{ route('Blog', ['kategori' => 'Smartphone']) }}">Smartphone</a></li>
                                <li><a href="{{ route('Blog', ['kategori' => 'Laptop & Komputer']) }}">Laptop & Komputer</a></li>
                                <li><a href="{{ route('Blog', ['kategori' => 'Tips Teknologi']) }}">Tips Teknologi</a></li>
                                <li><a href="{{ route('Blog', ['kategori' => 'Aksesori Gadget']) }}">Aksesori Gadget</a></li>
                            </ul>
                        </div>
                        <div class="recent-post">
                            <h4>Artikel Terbaru</h4>
                            <div class="recent-blog">
                                @foreach ($terbaru as $item)
                                <a href="{{ route('BlogDetails', $item->id) }}" class="rb-item">
                                    <div class="rb-pic">
                                        <img src="{{ asset('storage/blog/' . $item->gambar) }}" alt="">
                                    </div>
                                    <div class="rb-text">
                                        <h6>{{ $item->judul }}</h6>
                                        <p>{{ $item->kategori }} <span>- {{ $item->created_at->format('d M Y') }}</span></p>
                                    </div>
                                </a>
                                @endforeach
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
                        @foreach ($blogs as $blog)
                        <div class="col-lg-6 col-sm-6">
                            <div class="blog-item">
                                <div class="bi-pic">
                                    <img src="{{ asset('storage/blog/' . $blog->gambar) }}" alt="">
                                </div>
                                <div class="bi-text">
                                    <a href="{{ route('BlogDetails', $blog->id) }}">
                                        <h4>{{ $blog->judul }}</h4>
                                    </a>
                                    <p>{{ $blog->kategori }} <span>- {{ $blog->created_at->format('d M Y') }}</span></p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if ($blogs->isEmpty())
                        <div class="col-lg-12">
                            <p>Belum ada artikel yang cocok.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection