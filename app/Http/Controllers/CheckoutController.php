<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
     public function index()
    {
         $keranjang = session()->get('keranjang', []);

        if (count($keranjang) == 0) {
            return redirect()->route('ShoppingCart');
        }

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('landing.checkout', compact('keranjang', 'total'));
    }

     public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_depan' => 'required',
            'alamat'     => 'required',
            'kota'       => 'required',
            'email'      => 'required|email',
            'telepon'    => 'required|numeric',
        ], [
            'nama_depan.required' => 'Nama depan wajib diisi',
            'alamat.required'     => 'Alamat wajib diisi',
            'kota.required'       => 'Kota wajib diisi',
            'email.required'      => 'Email wajib diisi',
            'email.email'         => 'Format email salah',
            'telepon.required'    => 'Nomor telepon wajib diisi',
            'telepon.numeric'     => 'Nomor telepon harus angka',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (count($keranjang) == 0) {
            return redirect()->route('ShoppingCart');
        }

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $order = Order::create([
            'user_id'       => Auth::id(),
            'nama_penerima' => $request->nama_depan . ' ' . $request->nama_belakang,
            'alamat'        => $request->alamat . ' ' . $request->alamat_detail,
            'kota'          => $request->kota,
            'kode_pos'      => $request->kode_pos,
            'email'         => $request->email,
            'telepon'       => $request->telepon,
            'total'         => $total,
        ]);

         foreach ($keranjang as $id => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'nama'       => $item['nama'],
                'harga'      => $item['harga'],
                'jumlah'     => $item['jumlah'],
            ]);
        }

        // keranjang dikosongkan setelah jadi pesanan
        session()->forget('keranjang');

        return redirect()->route('Pesanan', $order->id);
    }

    public function pesanan($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        return view('landing.pesanan', compact('order'));
    }

    public function riwayat()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        return view('landing.pesanan-saya', compact('orders'));
    }


}
