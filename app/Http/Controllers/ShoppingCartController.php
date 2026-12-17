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

        if ($product->stok < 1) {
            return redirect()->route('Productdetail', $id)->with(['error' => 'Stok produk ini habis']);
        }

        // produk yang punya pilihan warna / varian harus dipilih dulu di halaman detail
        $warna = $request->input('warna');
        $varian = $request->input('varian');

        if (count($product->daftarWarna()) > 0 && !in_array($warna, $product->daftarWarna())) {
            return redirect()->route('Productdetail', $id)->with(['error' => 'Pilih warna terlebih dahulu']);
        }
        if (count($product->daftarVarian()) > 0 && !in_array($varian, $product->daftarVarian())) {
            return redirect()->route('Productdetail', $id)->with(['error' => 'Pilih varian (RAM/penyimpanan) terlebih dahulu']);
        }

        // satu baris keranjang = satu produk dengan pilihan yang sama
        $key = $product->id . '-' . substr(md5($warna . '|' . $varian), 0, 6);

        // jumlah tidak boleh melebihi stok (dihitung dari semua baris produk yang sama)
        $sisa = $product->stok - $this->jumlahProduk($keranjang, $product->id, $key);

        if ($sisa < 1) {
            return redirect()->route('ShoppingCart')->with(['error' => 'Jumlah ' . $product->nama . ' di keranjang sudah mencapai stok']);
        }

        $pesan = 'Produk berhasil ditambahkan ke keranjang';
        $lama = $keranjang[$key]['jumlah'] ?? 0;

        if ($lama + $jumlah > $sisa) {
            $jumlah = $sisa - $lama;
            $pesan = 'Jumlah disesuaikan dengan stok yang tersedia (' . $product->stok . ' unit)';
        }

        // pilihan yang sama sudah di keranjang sebanyak sisa stok, tidak ada yang bisa ditambah
        if ($jumlah < 1) {
            return redirect()->route('ShoppingCart')->with(['error' => 'Jumlah ' . $product->nama . ' di keranjang sudah mencapai stok']);
        }

        if (isset($keranjang[$key])) {
            $keranjang[$key]['jumlah'] += $jumlah;
        } else {
            $keranjang[$key] = [
                'product_id' => $product->id,
                'nama'       => $product->nama,
                'harga'      => $product->harga,
                'gambar'     => $product->gambar,
                'warna'      => $warna,
                'varian'     => $varian,
                'jumlah'     => $jumlah,
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('ShoppingCart')->with(['sukses' => $pesan]);
    }

    public function update(Request $request): RedirectResponse
    {
        $keranjang = session()->get('keranjang', []);
        $pesan = 'Keranjang diperbarui';

        foreach ($request->input('jumlah', []) as $key => $jumlah) {
            if (!isset($keranjang[$key])) {
                continue;
            }

            $product = Product::find($keranjang[$key]['product_id']);
            $jumlah = max(1, (int) $jumlah);

            if ($product) {
                $maksimal = $product->stok - $this->jumlahProduk($keranjang, $product->id, $key);

                if ($jumlah > $maksimal) {
                    $jumlah = max(1, $maksimal);
                    $pesan = 'Sebagian jumlah disesuaikan dengan stok yang tersedia';
                }
            }

            $keranjang[$key]['jumlah'] = $jumlah;
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('ShoppingCart')->with(['sukses' => $pesan]);
    }

    public function hapus($id): RedirectResponse
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);

        return redirect()->route('ShoppingCart')->with(['sukses' => 'Produk dihapus dari keranjang']);
    }

    // jumlah produk ini di keranjang, tidak termasuk baris yang sedang diubah
    private function jumlahProduk($keranjang, $productId, $kecualiKey)
    {
        $total = 0;

        foreach ($keranjang as $key => $item) {
            if ($item['product_id'] == $productId && $key != $kecualiKey) {
                $total += $item['jumlah'];
            }
        }

        return $total;
    }
}
