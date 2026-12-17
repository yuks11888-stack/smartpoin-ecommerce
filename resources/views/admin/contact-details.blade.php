@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Detail Pesan</h5>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th width="150">Nama</th>
                    <td>{{ $contact->nama }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $contact->email }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <th>Pesan</th>
                    <td>{!! nl2br(e($contact->pesan)) !!}</td>
                </tr>
            </table>
            <a href="{{ route('AdminContacts') }}" class="btn btn-light">Kembali</a>
            <a href="{{ route('AdminContactsDelete', $contact->id) }}" class="btn btn-danger" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
        </div>
    </div>
</main>
@endsection
