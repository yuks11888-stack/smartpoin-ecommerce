<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);
        $subtotal = 0;

        foreach ($keranjang as $item) {
            $product = Product::find($item['product_id']);
            $subtotal += $product ? $product->harga * $item['jumlah'] : 0;
        }

        $total = $subtotal;

        return view('landing.checkout', compact('keranjang', 'subtotal', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_depan' => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'nama_perusahaan' => 'nullable|string|max:255',
            'negara' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',
            'kode_pos' => 'nullable|string|max:20',
            'kota' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'buat_akun' => 'nullable|boolean',
            'metode_pembayaran' => 'required|in:gopay,dana,shopeepay,other_qris,bca_va,bni_va,bri_va,echannel',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('ShoppingCart')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $detailPesanan = [];
        $subtotal = 0;

        // jumlah per produk (satu produk bisa muncul di beberapa baris karena warna/varian beda)
        $jumlahPerProduk = [];
        foreach ($keranjang as $item) {
            $jumlahPerProduk[$item['product_id']] = ($jumlahPerProduk[$item['product_id']] ?? 0) + (int) $item['jumlah'];
        }

        foreach ($jumlahPerProduk as $productId => $jumlahMinta) {
            $stok = Product::findOrFail($productId);
            if ($jumlahMinta > $stok->stok) {
                return redirect()->route('ShoppingCart')
                    ->with('error', 'Stok ' . $stok->nama . ' tinggal ' . $stok->stok . ' unit. Kurangi jumlahnya di keranjang.');
            }
        }

        foreach ($keranjang as $item) {
            $product = Product::findOrFail($item['product_id']);
            $jumlah = max(1, (int) $item['jumlah']);
            $harga = $product->harga;
            $totalItem = $harga * $jumlah;

            $subtotal += $totalItem;

            $detailPesanan[] = [
                'product_id' => $product->id,
                'warna' => $item['warna'] ?? null,
                'varian' => $item['varian'] ?? null,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'subtotal' => $totalItem,
            ];
        }

        $order = DB::transaction(function () use ($request, $detailPesanan, $subtotal) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'nomor_pesanan' => 'SP-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'nama_depan' => $request->nama_depan,
                'nama_belakang' => $request->nama_belakang,
                'nama_perusahaan' => $request->nama_perusahaan,
                'negara' => $request->negara,
                'alamat_lengkap' => $request->alamat_lengkap,
                'kode_pos' => $request->kode_pos,
                'kota' => $request->kota,
                'email' => $request->email,
                'nomor_telepon' => $request->nomor_telepon,
                'buat_akun' => $request->boolean('buat_akun'),
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            foreach ($detailPesanan as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'warna' => $item['warna'],
                    'varian' => $item['varian'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order;
        });

        session()->forget('keranjang');

        return redirect()->route('PaymentPage', $order->id);
    }
}