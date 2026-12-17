<?php

namespace App\Http\Controllers;

use App\Models\Order;

use Illuminate\Http\Request;

class RiwayatOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();

        return view('landing.riwayat-order', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())->with('orderItems.product')->findOrFail($id);

        return view('landing.detail-order', compact('order'));
    }
}
