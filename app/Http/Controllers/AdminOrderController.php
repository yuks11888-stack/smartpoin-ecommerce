<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
     public function index()
    {
        return view('admin.orders');
    }

    public function show($id)
    {
        return view('admin.order-details', compact('id'));
    }
}
