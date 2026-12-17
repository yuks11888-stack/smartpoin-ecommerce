@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Order Details</h5>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <h4 class="fw-bold">Order #{{ $order->id }}</h4>
            <p class="mb-1">Customer ID: {{ $order->user_id }}</p>
            <p class="mb-1">Penerima: {{ $order->nama_penerima }}</p>
            <p class="mb-1">Email: {{ $order->email }}</p>
            <p class="mb-1">Telepon: {{ $order->telepon }}</p>
            <p class="mb-1">Alamat: {{ $order->alamat }}, {{ $order->kota }} {{ $order->kode_pos }}</p>
            <p class="mb-0">Tanggal: {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp{{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <h5 class="text-end">Total: Rp{{ number_format($order->total, 0, ',', '.') }}</h5>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('AdminOrdersUpdate', $order->id) }}" method="POST">
                @csrf
                <label class="form-label">Status Pembayaran</label>
                <select name="status" class="form-select mb-3">
                    @foreach (['Menunggu Pembayaran', 'Lunas', 'Gagal'] as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</main>
@endsection
