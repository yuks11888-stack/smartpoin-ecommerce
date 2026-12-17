@extends('admin.layouts.app')
@section('content')
<main>
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  <!--breadcrumb-->
  <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">eCommerce</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Orders</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->

  <form action="{{ route('AdminOrders') }}" method="GET" class="row g-3">
    <div class="col-auto">
      <div class="position-relative">
        <input class="form-control px-5" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nomor pesanan / customer">
        <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
      </div>
    </div>
    <div class="col-auto">
      <select name="status_pembayaran" class="form-select">
        <option value="">Semua Status Pembayaran</option>
        @foreach (['Pending', 'Berhasil', 'Ditolak', 'Dibatalkan', 'Kedaluwarsa'] as $st)
        <option value="{{ $st }}" {{ request('status_pembayaran') == $st ? 'selected' : '' }}>{{ $st }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-auto">
      <select name="status_pesanan" class="form-select">
        <option value="">Semua Status Pesanan</option>
        @foreach (['Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $st)
        <option value="{{ $st }}" {{ request('status_pesanan') == $st ? 'selected' : '' }}>{{ $st }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-primary px-4">Filter</button>
      <a href="{{ route('AdminOrders') }}" class="btn btn-light px-4">Reset</a>
    </div>
    <div class="col-auto ms-auto">
      <a href="{{ route('AdminOrdersCreate') }}" class="btn btn-primary px-4">
        <i class="bi bi-plus-lg me-2"></i>Add Order
      </a>
    </div>
  </form>

  <div class="card mt-4">
    <div class="card-body">
      <div class="customer-table">
        <div class="table-responsive white-space-nowrap">
          <table class="table align-middle" id="orderTable">
            <thead class="table-light">
              <tr>
                <th>Nomor Pesanan</th>
                <th>Total</th>
                <th>Customer</th>
                <th>Status Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Metode Pembayaran</th>
                <th>Tanggal</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($orders as $order)
              <tr>
                <td>
                  <a href="{{ route('AdminOrdersShow', $order->id) }}">
                    #{{ $order->nomor_pesanan }}
                  </a>
                </td>

                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>

                <td>
                  <div class="d-flex align-items-center gap-3">
                    <p class="mb-0 customer-name fw-bold">
                      {{ $order->nama_depan }} {{ $order->nama_belakang }}
                    </p>
                  </div>
                </td>

                <td>
                  <span class="lable-table bg-warning-subtle text-warning rounded border border-warning-subtle font-text2 fw-bold">
                    {{ $order->status_pembayaran }}
                  </span>
                </td>

                <td>
                  <span class="lable-table bg-primary-subtle text-primary rounded border border-primary-subtle font-text2 fw-bold">
                    {{ $order->status_pesanan }}
                  </span>
                </td>

                <td>{{ $order->metode_pembayaran }}</td>

                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('AdminOrdersShow', $order->id) }}" class="btn btn-sm btn-primary">
                      <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('AdminOrdersEdit', $order->id) }}" class="btn btn-sm btn-warning">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="{{ route('AdminOrdersDelete', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center">Pesanan tidak ditemukan.</td>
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