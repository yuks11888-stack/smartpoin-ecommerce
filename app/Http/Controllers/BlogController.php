<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::latest();

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->cari) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        $blogs = $query->get();
        $terbaru = Blog::latest()->take(4)->get();

        return view('landing.blog', compact('blogs', 'terbaru'));
    }
}
