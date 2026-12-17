<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function create()
    {
        $users = User::latest()->get();
        $products = Product::latest()->get();

        return view('admin.order-create', compact('users', 'products'));
    }

    public function show($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);
        return view('admin.order-details', compact('order'));
    }
    public function edit($id)
    {
        $order = Order::with('orderItems')->findOrFail($id);
        $users = User::latest()->get();
        $products = Product::latest()->get();

        return view('admin.order-update', compact('order', 'users', 'products'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:Pending,Diproses,Dikirim,Selesai,Dibatalkan',
            'status_pembayaran' => 'required|in:Pending,Berhasil,Ditolak,Dibatalkan,Kedaluwarsa',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'status_pesanan' => $request->status_pesanan,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        $payment = $order->payments()->latest()->first();

        if ($payment) {
            $payment->update([
                'status' => $request->status_pembayaran,
            ]);
        }

        return redirect()->route('AdminOrders')->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        $order->orderItems()->delete();
        $order->payments()->delete();
        $order->delete();

        return redirect()->route('AdminOrders')->with('success', 'Pesanan berhasil dihapus!');
    }
}
