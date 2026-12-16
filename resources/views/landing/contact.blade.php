@extends('landing.layouts.app')
@section('content')
 <section class="contact-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="contact-title">
                        <h4>Hubungi Kami</h4>
                        <p>Memiliki pertanyaan seputar produk gadget, pemesanan, atau layanan kami? Jangan ragu untuk menghubungi tim kami. Kami siap membantu memberikan informasi dan solusi terbaik untuk kebutuhan teknologi Anda.</p>
                    </div>
                    <div class="contact-widget">
                        <div class="cw-item">
                            <div class="ci-icon">
                                <i class="ti-location-pin"></i>
                            </div>
                            <div class="ci-text">
                                <span>Alamat:</span>
                                <p>Semarang, Jawa Tengah, Indonesia</p>
                            </div>
                        </div>
                        <div class="cw-item">
                            <div class="ci-icon">
                                <i class="ti-mobile"></i>
                            </div>
                            <div class="ci-text">
                                <span>Telepon:</span>
                                <p>+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="cw-item">
                            <div class="ci-icon">
                                <i class="ti-email"></i>
                            </div>
                            <div class="ci-text">
                                <span>Email:</span>
                                <p>support@gadgetstore.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="contact-form">
                        <div class="leave-comment">
                            <h4>Kirim Pesan</h4>
                            <p>Silakan kirim pertanyaan atau masukan Anda. Tim kami akan segera menghubungi Anda kembali.</p>
                            @if (session('sukses'))
                                <div class="alert alert-success">{{ session('sukses') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger">{{ $errors->first() }}</div>
                            @endif
                            <form action="{{ route('ContactStore') }}" method="POST" class="comment-form">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6">
                                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama Anda">
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="text" name="email" value="{{ old('email') }}" placeholder="Email Anda">
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea name="pesan" placeholder="Tulis pesan Anda">{{ old('pesan') }}</textarea>
                                        <button type="submit" class="site-btn">Kirim Pesan</button>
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