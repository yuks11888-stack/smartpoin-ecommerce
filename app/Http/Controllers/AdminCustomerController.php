<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
     public function index()
    {
        return view('admin.customers');
    }

    public function show($id)
    {
        return view('admin.customer-details', compact('id'));
    }
}
