@extends('landing.layouts.app')
@section('content')
<section class="blog-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog-details-inner">
                        <div class="blog-detail-title">
                            <h2>{{ $blog->judul }}</h2>
                            <p>{{ $blog->kategori }} <span>- {{ $blog->created_at->format('d M Y') }}</span></p>
                        </div>
                        <div class="blog-large-pic">
                            <img src="{{ asset('storage/blog/' . $blog->gambar) }}" alt="">
                        </div>
                        <div class="blog-detail-desc">
                            <p>{!! nl2br(e($blog->isi)) !!}</p>
                        </div>
                        <div class="tag-share">
                            <div class="details-tag">
                                <ul>
                                    <li><i class="fa fa-tags"></i></li>
                                    <li>{{ $blog->kategori }}</li>
                                </ul>
                            </div>
                            <div class="blog-share">
                                <span>Bagikan:</span>
                                <div class="social-links">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-google-plus"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-youtube-play"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="blog-post">
                            <div class="row">
                                <div class="col-lg-5 col-md-6">
                                    @if ($sebelumnya)
                                    <a href="{{ route('BlogDetails', $sebelumnya->id) }}" class="prev-blog">
                                        <div class="pb-pic">
                                            <i class="ti-arrow-left"></i>
                                            <img src="{{ asset('storage/blog/' . $sebelumnya->gambar) }}" width="80" alt="">
                                        </div>
                                        <div class="pb-text">
                                            <span>Artikel Sebelumnya:</span>
                                            <h5>{{ $sebelumnya->judul }}</h5>
                                        </div>
                                    </a>
                                    @endif
                                </div>
                                <div class="col-lg-5 offset-lg-2 col-md-6">
                                    @if ($selanjutnya)
                                    <a href="{{ route('BlogDetails', $selanjutnya->id) }}" class="next-blog">
                                        <div class="nb-pic">
                                            <img src="{{ asset('storage/blog/' . $selanjutnya->gambar) }}" width="80" alt="">
                                            <i class="ti-arrow-right"></i>
                                        </div>
                                        <div class="nb-text">
                                            <span>Artikel Selanjutnya:</span>
                                            <h5>{{ $selanjutnya->judul }}</h5>
                                        </div>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="posted-by">
                            <div class="pb-pic">
                                <img src="{{ asset('assets/img/blog/post-by.png') }}" alt="">
                            </div>
                            <div class="pb-text">
                                <a href="#">
                                    <h5>Tim Gadget Store</h5>
                                </a>
                                <p>Tim Gadget Store menghadirkan berbagai pilihan produk teknologi mulai dari smartphone, laptop, tablet, perangkat audio, hingga aksesori gadget. Kami juga menyediakan informasi, rekomendasi, dan tips teknologi untuk membantu pelanggan menemukan produk yang sesuai dengan kebutuhan dan aktivitas sehari-hari.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection