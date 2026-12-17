<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::latest();

        if ($request->cari) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }
        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->vendor) {
            $query->where('vendor', $request->vendor);
        }
        if ($request->stok == 'tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($request->stok == 'habis') {
            $query->where('stok', '<=', 0);
        }

        $products = $query->get();
        $daftarVendor = Product::whereNotNull('vendor')->where('vendor', '!=', '')->distinct()->orderBy('vendor')->pluck('vendor');
        $jumlahSemua = Product::count();
        $jumlahHabis = Product::where('stok', '<=', 0)->count();

        return view('admin.products', compact('products', 'daftarVendor', 'jumlahSemua', 'jumlahHabis'));
    }

    public function create()
    {
        return view('admin.product-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'      => 'required|min:3',
            'deskripsi' => 'nullable',
            'gambar'    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|numeric|min:0',
            'kategori'  => 'required',
        ], [
            'nama.required'     => 'Nama produk wajib diisi',
            'nama.min'          => 'Nama produk minimal 3 karakter',
            'gambar.required'   => 'Gambar produk wajib diunggah',
            'gambar.image'      => 'File harus berupa gambar',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB',
            'harga.required'    => 'Harga wajib diisi',
            'harga.numeric'     => 'Harga harus berupa angka',
            'stok.required'     => 'Stok wajib diisi',
            'kategori.required' => 'Kategori wajib dipilih',
        ]);

        $gambar = $request->file('gambar');
        $namaGambar = $gambar->hashName();

        $gambar->storeAs('produk', $namaGambar, 'public');

        Product::create([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $namaGambar,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
            'kategori'  => $request->kategori,
            'tags'      => $request->tags,
            'vendor'    => $request->vendor,
            'brand'     => $request->brand,
            'sku'       => $request->sku,
            'warna'     => $request->warna,
            'varian'    => $request->varian,
        ]);

        return redirect()->route('AdminProducts')->with(['sukses' => 'Data Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product-edit', compact('product'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product-details', compact('product'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'nama'      => 'required|min:3',
            'deskripsi' => 'nullable',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|numeric|min:0',
            'kategori'  => 'required',
        ], [
            'nama.required'     => 'Nama produk wajib diisi',
            'nama.min'          => 'Nama produk minimal 3 karakter',
            'gambar.image'      => 'File harus berupa gambar',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB',
            'harga.required'    => 'Harga wajib diisi',
            'harga.numeric'     => 'Harga harus berupa angka',
            'stok.required'     => 'Stok wajib diisi',
            'kategori.required' => 'Kategori wajib dipilih',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaGambar = $gambar->hashName();
            $gambar->storeAs('produk', $namaGambar, 'public');

            Storage::disk('public')->delete('produk/' . $product->gambar);

            $product->update([
                'nama'      => $request->nama,
                'deskripsi' => $request->deskripsi,
                'gambar'    => $namaGambar,
                'harga'     => $request->harga,
                'stok'      => $request->stok,
                'kategori'  => $request->kategori,
                'tags'      => $request->tags,
                'vendor'    => $request->vendor,
                'brand'     => $request->brand,
                'sku'       => $request->sku,
                'warna'     => $request->warna,
                'varian'    => $request->varian,
            ]);
        } else {
            $product->update([
                'nama'      => $request->nama,
                'deskripsi' => $request->deskripsi,
                'harga'     => $request->harga,
                'stok'      => $request->stok,
                'kategori'  => $request->kategori,
                'tags'      => $request->tags,
                'vendor'    => $request->vendor,
                'brand'     => $request->brand,
                'sku'       => $request->sku,
                'warna'     => $request->warna,
                'varian'    => $request->varian,
            ]);
        }

        return redirect()->route('AdminProducts')->with(['sukses' => 'Data Berhasil Diubah']);
    }

    public function destroy($id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        Storage::disk('public')->delete('produk/' . $product->gambar);
        $product->delete();

        return redirect()->route('AdminProducts')->with(['sukses' => 'Data Berhasil Dihapus']);
    }
}
