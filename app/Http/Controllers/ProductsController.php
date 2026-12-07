<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductsController extends Controller
{
     public function index(Request $request)
    {
        $query = Product::latest();

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $products = $query->get();

        return view('landing.product', compact('products'));
    }
}
