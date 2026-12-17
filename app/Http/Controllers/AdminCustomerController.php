<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminCustomerController extends Controller
{
     public function index()
    {
        $customers = User::where('role', 'customer')->withCount('orders')->latest()->get();
        return view('admin.customers', compact('customers'));
    }

    public function show($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $orders = $customer->orders()->latest()->get();

        return view('admin.customer-details', compact('customer', 'orders'));
    }

    public function destroy($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);

        if ($customer->orders()->count() > 0) {
            return redirect()->route('AdminCustomers')->with(['gagal' => 'Customer sudah punya pesanan, tidak bisa dihapus']);
        }

        $customer->delete();
        return redirect()->route('AdminCustomers')->with(['sukses' => 'Customer berhasil dihapus']);
    }
}

