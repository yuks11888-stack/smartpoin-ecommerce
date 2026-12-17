@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Pesan Masuk</h5>

    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach ($contacts as $contact)
                        <tr>
                            <td>{{ $contact->nama }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($contact->pesan, 60) }}</td>
                            <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('AdminContactsShow', $contact->id) }}" class="btn btn-sm btn-info">Show</a>
                                <a href="{{ route('AdminContactsDelete', $contact->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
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