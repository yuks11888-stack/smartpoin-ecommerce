<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Blog;

class HomeController extends Controller
{
     public function index()
    {
        $produkTerbaru = Product::latest()->take(8)->get();
        $produkPilihan = Product::inRandomOrder()->take(8)->get();
        $blogTerbaru = Blog::latest()->take(3)->get();

        return view('landing.home', compact('produkTerbaru', 'produkPilihan', 'blogTerbaru'));
    }
}
