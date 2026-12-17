<header class="top-header">
      <nav class="navbar navbar-expand justify-content-between">
          <div class="btn-toggle-menu">
            <span class="material-symbols-outlined">menu</span>
          </div>
          <form action="{{ route('AdminProducts') }}" method="GET" class="position-relative search-bar d-lg-block d-none">
            <input class="form-control form-control-sm rounded-5 px-5" type="search" name="cari" placeholder="Cari produk">
            <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50">search</span>
          </form>
            <ul class="navbar-nav top-right-menu gap-2">
              <li class="nav-item dark-mode">
                <a class="nav-link dark-mode-icon" href="javascript:;"><span class="material-symbols-outlined">dark_mode</span></a>
              </li>
            </ul>
       </nav>
</header>
