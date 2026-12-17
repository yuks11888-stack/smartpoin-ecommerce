<header class="header-section">
    <div class="header-top">
        <div class="container">
            <div class="ht-left">
                <div class="mail-service">
                    <i class=" fa fa-envelope"></i>
                    support@yuragadget.com
                </div>
                <div class="phone-service">
                    <i class=" fa fa-phone"></i>
                    +62 812-3456-7890
                </div>
            </div>
            <div class="ht-right">
                @auth
                    <a href="#" class="login-panel" onclick="event.preventDefault(); document.getElementById('form-logout').submit();"><i class="fa fa-user"></i> Logout</a>
                    <form id="form-logout" action="{{ route('Logout') }}" method="POST" hidden>
                        @csrf
                    </form>
                    <a href="{{ route('RiwayatOrder') }}" class="login-panel"><i class="fa fa-list"></i> Pesanan Saya</a>
                    <a href="{{ route('Profil') }}" class="login-panel"><i class="fa fa-user"></i> Profil</a>
                @else
                    <a href="{{ route('Login') }}" class="login-panel"><i class="fa fa-user"></i>Login</a>
                @endauth

                <div class="lan-selector">
                    <select class="language_drop" name="countries" id="countries" style="width:300px;">
                        <option value='yt' data-image="{{ asset('assets/img/flag-1.jpg') }}" data-imagecss="flag yt"
                            data-title="Indonesia">Indonesia</option>
                        <option value='yu' data-image="{{ asset('assets/img/flag-2.jpg') }}" data-imagecss="flag yu"
                            data-title="English">English</option>
                    </select>
                </div>
                <div class="top-social">
                    <a href="#"><i class="ti-facebook"></i></a>
                    <a href="#"><i class="ti-twitter-alt"></i></a>
                    <a href="#"><i class="ti-linkedin"></i></a>
                    <a href="#"><i class="ti-pinterest"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="inner-header">
            <div class="row">
                <div class="col-lg-2 col-md-2">
                    <div class="logo">
                        <a href="{{ route('Home') }}">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="">
                        </a>
                    </div>
                </div>
                <div class="col-lg-7 col-md-7">
                    <div class="advanced-search">
                        <button type="button" class="category-btn">All Catagory</button>
                         <form action="{{ route('Product') }}" method="GET" class="input-group">
                            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari produk gadget...">
                            <button type="submit"><i class="ti-search"></i></button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-3 text-right col-md-3">
                    <ul class="nav-right">
                        @php
                            $isiKeranjang = session('keranjang', []);
                            $totalHeader = 0;
                            foreach ($isiKeranjang as $item) {
                                $totalHeader += $item['harga'] * $item['jumlah'];
                            }
                        @endphp
                        <li class="cart-icon">
                            <a href="{{ route('ShoppingCart') }}">
                                <i class="icon_bag_alt"></i>
                                <span>{{ count($isiKeranjang) }}</span>
                            </a>
                            <div class="cart-hover">
                                <div class="select-items">
                                    <table>
                                        <tbody>
                                            @foreach ($isiKeranjang as $id => $item)
                                            <tr>
                                                <td class="si-pic"><img src="{{ asset('storage/produk/' . $item['gambar']) }}" width="70" alt=""></td>
                                                <td class="si-text">
                                                    <div class="product-selected">
                                                        <p>Rp{{ number_format($item['harga'], 0, ',', '.') }} x {{ $item['jumlah'] }}</p>
                                                        <h6>{{ $item['nama'] }}</h6>
                                                        @if (!empty($item['warna']) || !empty($item['varian']))
                                                            <small>{{ $item['warna'] ?? '' }} {{ !empty($item['warna']) && !empty($item['varian']) ? '/' : '' }} {{ $item['varian'] ?? '' }}</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="si-close">
                                                    <a href="{{ route('KeranjangHapus', $id) }}"><i class="ti-close"></i></a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="select-total">
                                    <span>Total:</span>
                                    <h5>Rp{{ number_format($totalHeader, 0, ',', '.') }}</h5>
                                </div>
                                <div class="select-button">
                                    <a href="{{ route('ShoppingCart') }}" class="primary-btn view-card">LIHAT KERANJANG</a>
                                    <a href="{{ route('Checkout') }}" class="primary-btn checkout-btn">CHECKOUT</a>
                                </div>
                            </div>
                        </li>
                        <li class="cart-price">Rp{{ number_format($totalHeader, 0, ',', '.') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="nav-item">
        <div class="container">
            <div class="nav-depart">
                <div class="depart-btn">
                    <i class="ti-menu"></i>
                    <span>Semua Kategori</span>
                    <ul class="depart-hover">
                        <li class="active"><a href="{{ route('Product', ['kategori' => 'Smartphone']) }}">Smartphone</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Laptop & Komputer']) }}">Laptop & Komputer</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Tablet']) }}">Tablet</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Smartwatch']) }}">Smartwatch</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Audio & Headphone']) }}">Audio & Headphone</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Aksesoris Gadget']) }}">Aksesoris Gadget</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Kamera']) }}">Kamera</a></li>
                        <li><a href="{{ route('Product', ['kategori' => 'Gaming']) }}">Gaming</a></li>
                    </ul>
                </div>
            </div>
            <nav class="nav-menu mobile-menu">
                <ul>
                    <li class="active"><a href="{{ route('Home') }}">Home</a></li>
                    <li><a href="{{ route('Product') }}">Shop</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('Product') }}">Semua Kategori</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Smartphone']) }}">Smartphone</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Laptop & Komputer']) }}">Laptop & Komputer</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Tablet']) }}">Tablet</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Smartwatch']) }}">Smartwatch</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Audio & Headphone']) }}">Audio & Headphone</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Aksesoris Gadget']) }}">Aksesoris Gadget</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Kamera']) }}">Kamera</a></li>
                            <li><a href="{{ route('Product', ['kategori' => 'Gaming']) }}">Gaming</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('Blog') }}">Blog</a></li>
                    <li><a href="{{ route('Contact') }}">Contact</a></li>
                    <li><a href="#">Pages</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('ShoppingCart') }}">Shopping Cart</a></li>
                            <li><a href="{{ route('Checkout') }}">Checkout</a></li>
                            <li><a href="{{ route('FAQ') }}">FAQ</a></li>
                            @guest
                                <li><a href="{{ route('Register') }}">Register</a></li>
                            @endguest
                        </ul>
                    </li>
                </ul>
            </nav>
            <div id="mobile-menu-wrap"></div>
        </div>
    </div>
</header>