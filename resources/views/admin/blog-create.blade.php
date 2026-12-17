@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Tambah Blog</h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('AdminBlogsStore') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="judul" value="{{ old('judul') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (['Smartphone', 'Laptop & Komputer', 'Tips Teknologi', 'Aksesori Gadget'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>
                    <textarea class="form-control" rows="8" name="isi">{{ old('isi') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, image/jpeg, image/png">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('AdminBlogs') }}" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</main>
@endsection
