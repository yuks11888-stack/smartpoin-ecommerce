@extends('admin.layouts.app')
@section('content')
<main>
  <!--breadcrumb-->
  <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Products</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <div class="product-count d-flex align-items-center gap-3 gap-lg-4 mb-4 fw-bold flex-wrap font-text1">
    <a href="{{ route('AdminProducts') }}"><span class="me-1">Semua</span><span class="text-secondary">({{ $jumlahSemua }})</span></a>
    <a href="{{ route('AdminProducts', ['stok' => 'tersedia']) }}"><span class="me-1">Stok Tersedia</span><span class="text-secondary">({{ $jumlahSemua - $jumlahHabis }})</span></a>
    <a href="{{ route('AdminProducts', ['stok' => 'habis']) }}"><span class="me-1">Stok Habis</span><span class="text-secondary">({{ $jumlahHabis }})</span></a>
  </div>

  <form action="{{ route('AdminProducts') }}" method="GET" class="row g-3">
    <div class="col-auto">
      <div class="position-relative">
        <input class="form-control px-5" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk">
        <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
      </div>
    </div>
    <div class="col-auto">
      <select name="kategori" class="form-select">
        <option value="">Semua Kategori</option>
        @foreach (['Smartphone', 'Laptop & Komputer', 'Tablet', 'Smartwatch', 'Audio & Headphone', 'Aksesoris Gadget', 'Kamera', 'Gaming'] as $kat)
        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
        @endforeach
      </select>
    </div>
    @if ($daftarVendor->count() > 0)
    <div class="col-auto">
      <select name="vendor" class="form-select">
        <option value="">Semua Vendor</option>
        @foreach ($daftarVendor as $vendor)
        <option value="{{ $vendor }}" {{ request('vendor') == $vendor ? 'selected' : '' }}>{{ $vendor }}</option>
        @endforeach
      </select>
    </div>
    @endif
    <div class="col-auto">
      <select name="stok" class="form-select">
        <option value="">Semua Stok</option>
        <option value="tersedia" {{ request('stok') == 'tersedia' ? 'selected' : '' }}>Stok Tersedia</option>
        <option value="habis" {{ request('stok') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-primary px-4">Filter</button>
      <a href="{{ route('AdminProducts') }}" class="btn btn-light px-4">Reset</a>
    </div>
    <div class="col-auto ms-auto">
      <a href="{{ route('AdminProductsCreate') }}" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-2"></i>Tambah Produk</a>
    </div>
  </form>

  @if (session('sukses'))
  <div class="alert alert-success">{{ session('sukses') }}</div>
  @endif

  <div class="card mt-4">
    <div class="card-body">
      <div class="product-table">
        <div class="table-responsive white-space-nowrap">
          <table class="table align-middle">
            <thead class="table-light">
              <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Tags</th>
                <th>Vendor</th>
                <th>Tanggal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($products as $product)
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <div class="product-box">
                      <img src="{{ asset('storage/produk/' . $product->gambar) }}" alt="">
                    </div>
                    <div class="product-info">
                      <a href="{{ route('AdminProductsShow', $product->id) }}" class="product-title">{{ $product->nama }}</a>
                      <p class="mb-0 product-category">Brand : {{ $product->brand }}</p>
                    </div>
                  </div>
                </td>
                <td>Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                <td>{{ $product->stok }}</td>
                <td>{{ $product->kategori }}</td>
                <td>
                  <div class="product-tags">
                    <span class="btn-tags">{{ $product->tags }}</span>
                  </div>
                </td>
                <td>
                  {{ $product->vendor }}
                </td>
                <td>
                  {{ $product->created_at->format('d M Y, H:i') }}
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('AdminProductsShow', $product->id) }}" class="btn btn-sm btn-primary">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('AdminProductsEdit', $product->id) }}" class="btn btn-sm btn-warning">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="{{ route('AdminProductsDelete', $product->id) }}" method="GET" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                      <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center">Produk tidak ditemukan.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection