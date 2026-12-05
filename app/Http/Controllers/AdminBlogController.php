<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminBlogController extends Controller
{
     public function index()
    {
        return view('admin.blogs');
    }

    public function create()
    {
        return view('admin.blog-create');
    }

    public function edit($id)
    {
        return view('admin.blog-edit', compact('id'));
    }
}
