@extends('admin.layouts.app')
@section('content')
<main>
    <div class="d-flex justify-content-between mb-3">
        <h5>Daftar Blog</h5>
        <a href="{{ route('AdminBlogsCreate') }}" class="btn btn-primary">Tambah Blog</a>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                        <tr>
                            <td><img src="{{ asset('storage/blog/' . $blog->gambar) }}" width="70" alt=""></td>
                            <td>{{ $blog->judul }}</td>
                            <td>{{ $blog->kategori }}</td>
                            <td>{{ $blog->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('AdminBlogsShow', $blog->id) }}" class="btn btn-sm btn-info">Show</a>
                                <a href="{{ route('AdminBlogsEdit', $blog->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ route('AdminBlogsDelete', $blog->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus blog ini?')">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection
