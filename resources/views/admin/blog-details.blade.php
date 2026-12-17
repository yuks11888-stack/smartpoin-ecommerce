@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Detail Blog</h5>

    <div class="card">
        <div class="card-body">
            <img src="{{ asset('storage/blog/' . $blog->gambar) }}" class="img-fluid mb-3" width="300" alt="">
            <table class="table">
                <tr>
                    <th width="150">Judul</th>
                    <td>{{ $blog->judul }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $blog->kategori }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $blog->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <th>Isi Artikel</th>
                    <td>{!! nl2br(e($blog->isi)) !!}</td>
                </tr>
            </table>
            <a href="{{ route('AdminBlogs') }}" class="btn btn-light">Kembali</a>
            <a href="{{ route('AdminBlogsEdit', $blog->id) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>
</main>
@endsection
