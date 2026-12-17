<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.order-details', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Pembayaran,Lunas,Gagal',
        ]);

        Order::findOrFail($id)->update(['status' => $request->status]);

        return redirect()->route('AdminOrdersShow', $id)->with(['sukses' => 'Status pesanan berhasil diubah']);
    }
}
