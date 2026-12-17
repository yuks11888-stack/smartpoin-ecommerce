<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
     public function index()
    {
        $user = Auth::user();
        return view('landing.profil', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|min:3',
            'email'    => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi',
            'email.required'     => 'Email wajib diisi',
            'email.unique'       => 'Email sudah terdaftar',
            'password.min'       => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sama',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        // password cuma diganti kalau diisi
        if ($request->password) {
            $data['password'] = $request->password;
        }

        Auth::user()->update($data);

        return redirect()->route('Profil')->with(['sukses' => 'Profil berhasil diubah']);
    }
}