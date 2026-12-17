@extends('landing.layouts.app')
@section('content')
    <div class="register-login-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="login-form">
                        <h2>Profil Saya</h2>

                        @if (session('sukses'))
                            <div class="alert alert-success">{{ session('sukses') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif

                        <form action="{{ route('ProfilUpdate') }}" method="POST">
                            @csrf
                            <div class="group-input">
                                <label>Nama *</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}">
                            </div>
                            <div class="group-input">
                                <label>Email *</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}">
                            </div>
                            <div class="group-input">
                                <label>Password Baru (kosongkan jika tidak diganti)</label>
                                <input type="password" name="password">
                            </div>
                            <div class="group-input">
                                <label>Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation">
                            </div>
                            <button type="submit" class="site-btn login-btn">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection