@extends('landing.layouts.app')
@section('content')
<section class="blog-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog-details-inner">
                        <div class="blog-detail-title">
                            <h2>Tips Memilih Gadget Terbaik Sesuai Kebutuhan</h2>
                            <p>Teknologi <span>- November 20, 2026</span></p>
                        </div>
                        <div class="blog-large-pic">
                            <img src="{{ asset('assets/img/blog/blog-detail.jpg') }}" alt="">
                        </div>
                        <div class="blog-detail-desc">
                            <p>Gadget telah menjadi bagian penting dalam kehidupan sehari-hari, mulai dari membantu pekerjaan, menunjang kegiatan belajar, hingga menjadi sarana hiburan. Berbagai pilihan perangkat seperti smartphone, laptop, tablet, smartwatch, dan aksesori teknologi kini tersedia dengan fitur serta spesifikasi yang beragam. Sebelum membeli, penting untuk memahami kebutuhan penggunaan dan memperhatikan beberapa hal seperti performa prosesor, kapasitas RAM, penyimpanan, kualitas layar, daya tahan baterai, serta fitur tambahan. Dengan memilih spesifikasi yang tepat, kamu bisa mendapatkan gadget yang nyaman digunakan dan sesuai dengan anggaran.
                            </p>
                        </div>
                        <div class="blog-quote">
                            <p>“Gadget terbaik bukan selalu yang paling mahal, tetapi perangkat yang mampu memenuhi kebutuhan dan memberikan manfaat maksimal bagi penggunanya.” <span>- Gadget Store</span></p>
                        </div>
                        <div class="blog-more">
                            <div class="row">
                                <div class="col-sm-4">
                                    <img src="{{ asset('assets/img/blog/blog-detail-1.jpg') }}" alt="">
                                </div>
                                <div class="col-sm-4">
                                    <img src="{{ asset('assets/img/blog/blog-detail-2.jpg') }}" alt="">
                                </div>
                                <div class="col-sm-4">
                                    <img src="{{ asset('assets/img/blog/blog-detail-3.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <p>Selain spesifikasi, hal lain yang tidak kalah penting adalah memastikan produk yang dibeli memiliki kualitas dan keaslian yang terjamin. Pilih toko gadget terpercaya yang menyediakan informasi produk secara lengkap, garansi resmi, serta layanan pelanggan yang responsif. Perhatikan juga kelengkapan produk, kebijakan pengembalian, dan layanan purna jual sebelum melakukan transaksi. Dengan berbelanja di tempat yang tepat, kamu bisa mendapatkan produk teknologi berkualitas dengan pengalaman belanja yang lebih aman dan nyaman.
                        </p>
                        <div class="tag-share">
                            <div class="details-tag">
                                <ul>
                                    <li><i class="fa fa-tags"></i></li>
                                    <li>Gadget</li>
                                    <li>Smartphone</li>
                                    <li>Teknologi</li>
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
                                    <a href="#" class="prev-blog">
                                        <div class="pb-pic">
                                            <i class="ti-arrow-left"></i>
                                            <img src="{{ asset('assets/img/blog/prev-blog.png') }}" alt="">
                                        </div>
                                        <div class="pb-text">
                                            <span>Artikel Sebelumnya:</span>
                                            <h5>Rekomendasi Smartphone Terbaik untuk Berbagai Kebutuhan</h5>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-5 offset-lg-2 col-md-6">
                                    <a href="#" class="next-blog">
                                        <div class="nb-pic">
                                            <img src="{{ asset('assets/img/blog/next-blog.png') }}" alt="">
                                            <i class="ti-arrow-right"></i>
                                        </div>
                                        <div class="nb-text">
                                            <span>Artikel Selanjutnya:</span>
                                            <h5>Tips Merawat Gadget agar Awet dan Tetap Optimal</h5>
                                        </div>
                                    </a>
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
                        <div class="leave-comment">
                            <h4>Tinggalkan Komentar</h4>
                            <form action="#" class="comment-form">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <input type="text" placeholder="Nama">
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="text" placeholder="Email">
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea placeholder="Tulis komentar"></textarea>
                                        <button type="submit" class="site-btn">Kirim Komentar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection