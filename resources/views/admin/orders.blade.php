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
    <div class="ms-auto">
      <div class="btn-group">
        <button type="button" class="btn btn-primary">Settings</button>
        <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
          <span class="visually-hidden">Toggle Dropdown</span>
        </button>
        <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">
          <a class="dropdown-item" href="#" onclick="window.location.reload(); return false;">Refresh Data</a>
          <a class="dropdown-item" href="#" onclick="resetFilters(); return false;">Reset Filter</a>
        </div>
      </div>
    </div>
  </div>
  <!--end breadcrumb-->

  <div class="product-count d-flex align-items-center gap-3 gap-lg-4 mb-4 fw-bold flex-wrap font-text1">
    <a href="#" data-order-filter="all">
      <span class="me-1">All</span>
      <span class="text-secondary">({{ $orders->count() }})</span>
    </a>
    <a href="#" data-order-filter="pending-payment">
      <span class="me-1">Pending Payment</span>
      <span class="text-secondary">({{ $orders->where('status_pembayaran', 'Pending')->count() }})</span>
    </a>
    <a href="#" data-order-filter="incomplete">
      <span class="me-1">Incomplete</span>
      <span class="text-secondary">({{ $orders->where('status_pesanan', 'Pending')->count() }})</span>
    </a>
    <a href="#" data-order-filter="completed">
      <span class="me-1">Completed</span>
      <span class="text-secondary">({{ $orders->where('status_pesanan', 'Completed')->count() }})</span>
    </a>
    <a href="#" data-order-filter="refunded">
      <span class="me-1">Refunded</span>
      <span class="text-secondary">({{ $orders->where('status_pembayaran', 'Refunded')->count() }})</span>
    </a>
    <a href="#" data-order-filter="failed">
      <span class="me-1">Failed</span>
      <span class="text-secondary">({{ $orders->where('status_pembayaran', 'Failed')->count() }})</span>
    </a>
  </div>

  <div class="row g-3">
    <div class="col-auto">
      <div class="position-relative">
        <input id="searchOrder" class="form-control px-5" type="search" placeholder="Search Customers">
        <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
      </div>
    </div>

    <div class="col-auto flex-grow-1 overflow-auto">
      <div class="btn-group position-static">
        <div class="btn-group position-static">
          <button type="button" class="btn border btn-light dropdown-toggle px-4" data-bs-toggle="dropdown" aria-expanded="false">
            Payment Status
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-filter-type="payment" data-filter-value="all">All Payment Status</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="payment" data-filter-value="Pending">Pending</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="payment" data-filter-value="Paid">Paid</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="payment" data-filter-value="Failed">Failed</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="payment" data-filter-value="Refunded">Refunded</a></li>
          </ul>
        </div>

        <div class="btn-group position-static">
          <button type="button" class="btn border btn-light dropdown-toggle px-4" data-bs-toggle="dropdown" aria-expanded="false">
            Order Status
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-filter-type="order" data-filter-value="all">All Order Status</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="order" data-filter-value="Pending">Pending</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="order" data-filter-value="Processing">Processing</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="order" data-filter-value="Shipped">Shipped</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="order" data-filter-value="Completed">Completed</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="order" data-filter-value="Cancelled">Cancelled</a></li>
          </ul>
        </div>

        <div class="btn-group position-static">
          <button type="button" class="btn border btn-light dropdown-toggle px-4" data-bs-toggle="dropdown" aria-expanded="false">
            More Filters
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#" data-filter-type="method" data-filter-value="all">All Payment Methods</a></li>
            <li><a class="dropdown-item" href="#" data-filter-type="method" data-filter-value="ewallet_qris">QRIS</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="col-auto">
      <div class="d-flex align-items-center gap-2 justify-content-lg-end">
        <button type="button" class="btn btn-light px-4" id="exportOrder">
          <i class="bi bi-box-arrow-right me-2"></i>Export
        </button>
        <a href="{{ route('AdminOrdersCreate') }}" class="btn btn-primary px-4">
          <i class="bi bi-plus-lg me-2"></i>Add Order
        </a>
      </div>
    </div>
  </div>
  <!--end row-->

  <div class="card mt-4">
    <div class="card-body">
      <div class="customer-table">
        <div class="table-responsive white-space-nowrap">
          <table class="table align-middle" id="orderTable">
            <thead class="table-light">
              <tr>
                <th>
                  <input class="form-check-input" type="checkbox" id="selectAll">
                </th>
                <th>Order Id</th>
                <th>Price</th>
                <th>Customer</th>
                <th>Payment Status</th>
                <th>Completed Payment</th>
                <th>Delivery Type</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($orders as $order)
              <tr
                data-payment="{{ $order->status_pembayaran }}"
                data-order="{{ $order->status_pesanan }}"
                data-method="{{ $order->metode_pembayaran }}">
                <td>
                  <input class="form-check-input order-checkbox" type="checkbox" value="{{ $order->id }}">
                </td>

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
                <td colspan="8" class="text-center">Belum ada pesanan.</td>
              </tr>
              @endforelse
              <tr id="noOrderFound" style="display: none;">
                <td colspan="8" class="text-center">Pesanan tidak ditemukan.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection