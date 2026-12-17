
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
          <li class="breadcrumb-item"><a href="{{ route('AdminOrders') }}">Orders</a></li>
          <li class="breadcrumb-item active" aria-current="page">Add Order</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->

  <h6 class="mb-0 text-uppercase">Tambah Pesanan</h6>
  <hr/>

  <form action="{{ route('AdminOrdersStore') }}" method="POST">
    @csrf

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row g-3">
      <div class="col-12 col-lg-8">
        <div class="card">
          <div class="card-body">

            <div class="mb-4">
              <h5 class="mb-3">Informasi Pelanggan</h5>
              <label class="form-label">Email Pelanggan</label>
              <select class="form-select" name="user_id">
                <option value="">-- Pilih Email Pelanggan --</option>
                @foreach ($users as $user)
                  <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->email }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Produk Pesanan</h5>
              <label class="form-label">Nama Produk</label>
              <select class="form-select" name="product_id">
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                  <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->nama }} - Rp{{ number_format($product->harga, 0, ',', '.') }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Jumlah Produk</h5>
              <input type="number" class="form-control" name="jumlah" value="{{ old('jumlah') }}" placeholder="Masukkan jumlah produk" min="1">
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Alamat Pengiriman</h5>
              <textarea class="form-control" name="alamat_lengkap" cols="4" rows="4" placeholder="Masukkan alamat lengkap">{{ old('alamat_lengkap') }}</textarea>
            </div>

            <div class="row g-3">
              <div class="col-12 col-lg-6">
                <label class="form-label fw-bold">Kota</label>
                <input type="text" class="form-control" name="kota" value="{{ old('kota') }}" placeholder="Masukkan kota">
              </div>

              <div class="col-12 col-lg-6">
                <label class="form-label fw-bold">Negara</label>
                <input type="text" class="form-control" name="negara" value="{{ old('negara') }}" placeholder="Masukkan negara">
              </div>

              <div class="col-12 col-lg-6">
                <label class="form-label fw-bold">Kode Pos</label>
                <input type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos') }}" placeholder="Masukkan kode pos">
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <a href="{{ route('AdminOrders') }}" class="btn btn-danger px-4">Discard</a>
              <button type="submit" class="btn btn-primary px-4">Publish</button>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h5 class="mb-3">Pembayaran</h5>

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-bold">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-select">
                  <option value="">-- Pilih Pembayaran --</option>
                  <option value="ewallet_qris" {{ old('metode_pembayaran') == 'ewallet_qris' ? 'selected' : '' }}>QRIS</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h5 class="mb-3">Status Pesanan</h5>

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-bold">Status Pesanan</label>
                <input type="text" class="form-control" value="Pending" disabled>
              </div>

              <div class="col-12">
                <label class="form-label fw-bold">Status Pembayaran</label>
                <input type="text" class="form-control" value="Pending" disabled>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</main>
@endsection
