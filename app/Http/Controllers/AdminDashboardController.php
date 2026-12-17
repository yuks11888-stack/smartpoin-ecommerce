<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
     public function index()
    {
        $totalProduk = Product::count();
        $totalCustomer = User::where('role', 'customer')->count();
        $totalOrder = Order::count();
        $pendapatan = Order::where('status_pembayaran', 'Berhasil')->sum('total');
        $orderTerbaru = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProduk', 'totalCustomer', 'totalOrder', 'pendapatan', 'orderTerbaru'));
    }
}
