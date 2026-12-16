@extends('landing.layouts.app')
@section('content')
    <section class="shopping-cart spad">
        <div class="container">
            <div class="cart-table">
                <table>
                    <thead>
                        <tr>
                            <th>No Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                         @forelse ($orders as $order)
                        <tr>
                            <td class="first-row">#{{ $order->id }}</td>
                            <td class="first-row">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="p-price first-row">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="first-row">{{ $order->status }}</td>
                            <td class="first-row"><a href="{{ route('Pesanan', $order->id) }}">Lihat</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="first-row">Belum ada pesanan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection