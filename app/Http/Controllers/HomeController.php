<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
     public function index()
    {
        $produkTerbaru = Product::latest()->take(8)->get();
        $produkPilihan = Product::inRandomOrder()->take(8)->get();

        return view('landing.home', compact('produkTerbaru', 'produkPilihan'));
    }
}
