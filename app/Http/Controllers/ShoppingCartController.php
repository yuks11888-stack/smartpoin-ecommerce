<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Product;

class ShoppingCartController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        $total = 0;

        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('landing.shopping-cart', compact('keranjang', 'total'));
    }

    public function tambah(Request $request, $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $keranjang = session()->get('keranjang', []);
        $jumlah = max(1, (int) $request->input('jumlah', 1));

        // kalau produk sudah ada, jumlahnya saja yang ditambah
        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah'] += $jumlah;
        } else {
            $keranjang[$id] = [
                'nama'   => $product->nama,
                'harga'  => $product->harga,
                'gambar' => $product->gambar,
                'jumlah' => $jumlah,
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('ShoppingCart')->with(['sukses' => 'Produk berhasil ditambahkan ke keranjang']);
    }

    public function update(Request $request): RedirectResponse
    {
        $keranjang = session()->get('keranjang', []);

        foreach ($request->input('jumlah', []) as $id => $jumlah) {
            if (isset($keranjang[$id])) {
                $keranjang[$id]['jumlah'] = max(1, (int) $jumlah);
            }
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('ShoppingCart')->with(['sukses' => 'Keranjang diperbarui']);
    }

    public function hapus($id): RedirectResponse
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);

        return redirect()->route('ShoppingCart')->with(['sukses' => 'Produk dihapus dari keranjang']);
    }
}
