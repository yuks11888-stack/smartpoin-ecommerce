 <aside class="sidebar-wrapper">
          <div class="sidebar-header">
            <div class="logo-icon">
              <img src="{{ asset('asset/images/logo-icon.png') }}" class="logo-img" alt="">
            </div>
            <div class="logo-name flex-grow-1">
              <h5 class="mb-0">TEKNOVA</h5>
            </div>
            <div class="sidebar-close ">
              <span class="material-symbols-outlined">close</span>
            </div>
          </div>
          <div class="sidebar-nav" data-simplebar="true">
            
              <!--navigation-->
              <ul class="metismenu" id="menu">
                <li>
                  <a href="{{ route('dashboard') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">home</span>
                    </div>
                    <div class="menu-title">Dashboard</div>
                  </a>
                </li>
                
                <li>
                  <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><span class="material-symbols-outlined">shopping_cart</span>
                    </div>
                    <div class="menu-title">eCommerce</div>
                  </a>
                  <ul>
                    <li><a href="{{ route('AdminProductsCreate') }}"><span class="material-symbols-outlined">arrow_right</span>Tambah Produk</a></li>
                    <li><a href="{{ route('AdminProducts') }}"><span class="material-symbols-outlined">arrow_right</span>Produk</a></li>
                    <li><a href="{{ route('AdminCustomers') }}"><span class="material-symbols-outlined">arrow_right</span>Customers</a></li>
                    <li><a href="{{ route('AdminCustomers') }}"><span class="material-symbols-outlined">arrow_right</span>Customer Details</a></li>
                    <li><a href="{{ route('AdminOrders') }}"><span class="material-symbols-outlined">arrow_right</span>Orders</a></li>
                    <li><a href="{{ route('AdminOrders') }}"><span class="material-symbols-outlined">arrow_right</span>Order Details</a></li>
                    <li><a href="{{ route('AdminContacts') }}"><span class="material-symbols-outlined">arrow_right</span>Pesan Masuk</a></li>
                    </li>
                  </ul>
                </li>
                <li>
                  <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><span class="material-symbols-outlined">article</span>
                    </div>
                    <div class="menu-title">Blog</div>
                  </a>
                  <ul>
                    <li><a href="{{ route('AdminBlogsCreate') }}"><span class="material-symbols-outlined">arrow_right</span>Tambah Blog</a></li>
                    <li><a href="{{ route('AdminBlogs') }}"><span class="material-symbols-outlined">arrow_right</span>Daftar Blog</a></li>
                  </ul>
                </li>
                <li>
                  <a href="{{ route('Home') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">shop</span>
                    </div>
                    <div class="menu-title">Lihat Toko</div>
                  </a>
                </li>
              </ul>
              <!--end navigation-->

              
          </div>
          <div class="sidebar-bottom dropdown dropup-center dropup">
              <div class="dropdown-toggle d-flex align-items-center px-3 gap-3 w-100 h-100" data-bs-toggle="dropdown">
                <div class="user-img">
                   <img src="{{ asset('asset/images/avatars/01.png') }}" alt="">
                </div>
                <div class="user-info">
                  <h5 class="mb-0 user-name">{{ Auth::user()->name }}</h5>
                  <p class="mb-0 user-designation">Administrator</p>
                </div>
              </div>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <form action="{{ route('Logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item"><span class="material-symbols-outlined me-2">
                      logout
                      </span><span>Logout</span></button>
                  </form>
                </li>
              </ul>
          </div>
     </aside>