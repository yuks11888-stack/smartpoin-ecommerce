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
                    <form action="{{ route('Logout') }}" method="POST" class="login-panel">
                        @csrf
                        <button type="submit" style="border:0; background:none; padding:0;"><i class="fa fa-user"></i> Logout</button>
                    </form>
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
                        <div class="input-group">
                            <input type="text" placeholder="Cari produk gadget...">
                            <button type="button"><i class="ti-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 text-right col-md-3">
                    <ul class="nav-right">
                        <li class="heart-icon">
                            <a href="#">
                                <i class="icon_heart_alt"></i>
                                <span>1</span>
                            </a>
                        </li>
                        <li class="cart-icon">
                            <a href="{{ route('ShoppingCart') }}">
                                <i class="icon_bag_alt"></i>
                                <span>3</span>
                            </a>
                            <div class="cart-hover">
                                <div class="select-items">
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td class="si-pic"><img src="{{ asset('assets/img/select-product-1.jpg') }}" alt=""></td>
                                                <td class="si-text">
                                                    <div class="product-selected">
                                                        <p>Rp5.499.000 x 1</p>
                                                        <h6>Samsung Galaxy A56 5G</h6>
                                                    </div>
                                                </td>
                                                <td class="si-close">
                                                    <i class="ti-close"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="si-pic"><img src="{{ asset('assets/img/select-product-2.jpg') }}" alt=""></td>
                                                <td class="si-text">
                                                    <div class="product-selected">
                                                        <p>Rp2.799.000 x 1</p>
                                                        <h6>Xiaomi Redmi Note 14</h6>
                                                    </div>
                                                </td>
                                                <td class="si-close">
                                                    <i class="ti-close"></i>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="select-total">
                                    <span>Total:</span>
                                    <h5>Rp8.298.000</h5>
                                </div>
                                <div class="select-button">
                                    <a href="{{ route('ShoppingCart') }}" class="primary-btn view-card">LIHAT KERANJANG</a>
                                    <a href="{{ route('Checkout') }}" class="primary-btn checkout-btn">CHECKOUT</a>
                                </div>
                            </div>
                        </li>
                        <li class="cart-price">Rp8.298.000</li>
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
                        <li class="active"><a href="{{ route('Product') }}">Smartphone</a></li>
                        <li><a href="{{ route('Product') }}">Laptop & Komputer</a></li>
                        <li><a href="{{ route('Product') }}">Tablet</a></li>
                        <li><a href="{{ route('Product') }}">Smartwatch</a></li>
                        <li><a href="{{ route('Product') }}">Audio & Headphone</a></li>
                        <li><a href="{{ route('Product') }}">Aksesoris Gadget</a></li>
                        <li><a href="{{ route('Product') }}">Kamera</a></li>
                        <li><a href="{{ route('Product') }}">Gaming</a></li>
                    </ul>
                </div>
            </div>
            <nav class="nav-menu mobile-menu">
                <ul>
                    <li class="active"><a href="{{ route('Home') }}">Home</a></li>
                    <li><a href="{{ route('Product') }}">Shop</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('Product') }}">Smartphone</a></li>
                            <li><a href="{{ route('Product') }}">Laptop</a></li>
                            <li><a href="{{ route('Product') }}">Aksesoris</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('Blog') }}">Blog</a></li>
                    <li><a href="{{ route('Contact') }}">Contact</a></li>
                    <li><a href="#">Pages</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('BlogDetails') }}">Blog Details</a></li>
                            <li><a href="{{ route('ShoppingCart') }}">Shopping Cart</a></li>
                            <li><a href="{{ route('Checkout') }}">Checkout</a></li>
                            <li><a href="{{ route('FAQ') }}">FAQ</a></li>
                            <li><a href="{{ route('Register') }}">Register</a></li>
                            <li><a href="{{ route('Login') }}">Login</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
            <div id="mobile-menu-wrap"></div>
        </div>
    </div>
</header>