<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::latest();

        if ($request->cari) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nomor_pesanan', 'like', '%' . $cari . '%')
                  ->orWhere('nama_depan', 'like', '%' . $cari . '%')
                  ->orWhere('nama_belakang', 'like', '%' . $cari . '%');
            });
        }
        if ($request->status_pembayaran) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }
        if ($request->status_pesanan) {
            $query->where('status_pesanan', $request->status_pesanan);
        }

        $orders = $query->get();
        return view('admin.orders', compact('orders'));
    }

    public function create()
    {
        $users = User::latest()->get();
        $products = Product::latest()->get();

        return view('admin.order-create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'product_id'     => 'required|exists:products,id',
            'jumlah'         => 'required|integer|min:1',
            'alamat_lengkap' => 'required',
            'kota'           => 'required',
            'negara'         => 'required',
        ], [
            'user_id.required'        => 'Customer wajib dipilih',
            'product_id.required'     => 'Produk wajib dipilih',
            'jumlah.required'         => 'Jumlah wajib diisi',
            'alamat_lengkap.required' => 'Alamat wajib diisi',
            'kota.required'           => 'Kota wajib diisi',
            'negara.required'         => 'Negara wajib diisi',
        ]);

        $user = User::findOrFail($request->user_id);
        $product = Product::findOrFail($request->product_id);
        $total = $product->harga * $request->jumlah;

        DB::transaction(function () use ($request, $user, $product, $total) {
            $order = Order::create([
                'user_id'           => $user->id,
                'nomor_pesanan'     => 'SP-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'nama_depan'        => $user->name,
                'nama_belakang'     => '-',
                'negara'            => $request->negara,
                'alamat_lengkap'    => $request->alamat_lengkap,
                'kode_pos'          => $request->kode_pos,
                'kota'              => $request->kota,
                'email'             => $user->email,
                'nomor_telepon'     => '-',
                'subtotal'          => $total,
                'total'             => $total,
                'metode_pembayaran' => 'manual',
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'jumlah'     => $request->jumlah,
                'harga'      => $product->harga,
                'subtotal'   => $total,
            ]);
        });

        return redirect()->route('AdminOrders')->with('success', 'Pesanan berhasil ditambahkan!');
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

        $order = Order::with('orderItems')->findOrFail($id);

        if ($request->status_pembayaran == 'Berhasil' && $order->status_pembayaran != 'Berhasil') {
            $order->kurangiStok();
        }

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
