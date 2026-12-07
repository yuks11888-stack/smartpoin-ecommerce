<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductDetailController extends Controller
{
     public function index($id)
    {
        $product = Product::findOrFail($id);
        return view('landing.product-details', compact('product'));
    }
}
