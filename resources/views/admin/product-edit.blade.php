@extends('admin.layouts.app')
@section('content')
<main>
    <h5 class="mb-3">Edit Produk</h5>

    <form action="{{ route('AdminProductsUpdate', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('admin.partials.product-form')
    </form>
</main>
@endsection
