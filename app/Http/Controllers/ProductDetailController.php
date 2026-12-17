<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductDetailController extends Controller
{
     public function index($id)
    {
        $product = Product::findOrFail($id);
        $terkait = Product::where('kategori', $product->kategori)
                    ->where('id', '!=', $product->id)
                    ->take(4)
                    ->get();

        return view('landing.product-details', compact('product', 'terkait'));
    }
}
