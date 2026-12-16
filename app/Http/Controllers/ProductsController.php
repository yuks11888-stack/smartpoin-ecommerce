<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductsController extends Controller
{
     public function index(Request $request)
    {
        $query = Product::query();

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // pencarian dari header dan tags
        if ($request->cari) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%$cari%")
                  ->orWhere('kategori', 'like', "%$cari%")
                  ->orWhere('brand', 'like', "%$cari%")
                  ->orWhere('tags', 'like', "%$cari%");
            });
        }

        if ($request->brand) {
            $query->whereIn('brand', $request->brand);
        }

        // yang diambil angkanya saja, huruf Rp dibuang
        if ($request->min) {
            $query->where('harga', '>=', (int) preg_replace('/\D/', '', $request->min));
        }

        if ($request->max) {
            $query->where('harga', '<=', (int) preg_replace('/\D/', '', $request->max));
        }

        if ($request->urut == 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($request->urut == 'termahal') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->get();

        return view('landing.product', compact('products'));
    }
}
