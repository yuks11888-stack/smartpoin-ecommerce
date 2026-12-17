@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Edit Blog</h5>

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
            <form action="{{ route('AdminBlogsUpdate', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="judul" value="{{ old('judul', $blog->judul) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (['Smartphone', 'Laptop & Komputer', 'Tips Teknologi', 'Aksesori Gadget'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $blog->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>
                    <textarea class="form-control" rows="8" name="isi">{{ old('isi', $blog->isi) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, image/jpeg, image/png">
                    <img src="{{ asset('storage/blog/' . $blog->gambar) }}" width="120" class="mt-2">
                    <p class="text-muted mb-0">Kosongkan jika gambar tidak diganti.</p>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('AdminBlogs') }}" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</main>
@endsection
