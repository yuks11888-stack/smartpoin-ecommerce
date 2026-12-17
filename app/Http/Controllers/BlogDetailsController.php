<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogDetailsController extends Controller
{
    public function index($id)
    {
        $blog = Blog::findOrFail($id);

        // artikel sebelumnya (lebih lama) dan selanjutnya (lebih baru)
        $sebelumnya = Blog::where('id', '<', $blog->id)->orderBy('id', 'desc')->first();
        $selanjutnya = Blog::where('id', '>', $blog->id)->orderBy('id')->first();

        return view('landing.blog-details', compact('blog', 'sebelumnya', 'selanjutnya'));
    }
}
