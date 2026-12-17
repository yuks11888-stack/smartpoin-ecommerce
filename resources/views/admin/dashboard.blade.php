@extends('admin.layouts.app')
@section('content')
<main>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4">
        @foreach ([
            ['Total Produk', $totalProduk, 'primary', 'bi-box-seam'],
            ['Total Customer', $totalCustomer, 'success', 'bi-people-fill'],
            ['Total Pesanan', $totalOrder, 'warning', 'bi-basket2-fill'],
            ['Pendapatan', 'Rp' . number_format($pendapatan, 0, ',', '.'), 'danger', 'bi-cash-stack'],
        ] as [$judul, $angka, $warna, $ikon])
        <div class="col">
            <div class="card radius-10 border-0 border-start border-{{ $warna }} border-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-1">{{ $judul }}</p>
                            <h4 class="mb-0 text-{{ $warna }}">{{ $angka }}</h4>
                        </div>
                        <div class="ms-auto widget-icon bg-{{ $warna }} text-white">
                            <i class="bi {{ $ikon }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Pesanan Terbaru</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order Id</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orderTerbaru as $order)
                        <tr>
                            <td><a href="{{ route('AdminOrdersShow', $order->id) }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->nama_depan }} {{ $order->nama_belakang }}</td>
                            <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>{{ $order->status_pembayaran }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection