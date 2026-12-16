<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Contact;

class ContactController extends Controller
{
     public function index()
    {
        return view('landing.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email',
            'pesan' => 'required|min:5',
        ], [
            'nama.required'  => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email'    => 'Format email salah',
            'pesan.required' => 'Pesan wajib diisi',
            'pesan.min'      => 'Pesan minimal 5 karakter',
        ]);

        Contact::create([
            'nama'  => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan,
        ]);

        return redirect()->route('Contact')->with(['sukses' => 'Pesan berhasil dikirim']);
    }
}
