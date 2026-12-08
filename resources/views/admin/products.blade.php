@extends('admin.layouts.app')
@section('content')
<main>
       <!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">eCommerce</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
						</li>
						<li class="breadcrumb-item active" aria-current="page">Products</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<div class="btn-group">
					<button type="button" class="btn btn-primary">Settings</button>
					<button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
					</button>
					<div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	
		<a class="dropdown-item" href="javascript:;">Action</a>
						<a class="dropdown-item" href="javascript:;">Another action</a>
						<a class="dropdown-item" href="javascript:;">Something else here</a>
						<div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
					</div>
				</div>
			</div>
		</div>
		<!--end breadcrumb-->


        <div class="product-count d-flex align-items-center gap-3 gap-lg-4 mb-4 fw-bold flex-wrap font-text1">
          <a href="javascript:;"><span class="me-1">All</span><span class="text-secondary">(88754)</span></a>
          <a href="javascript:;"><span class="me-1">Published</span><span class="text-secondary">(56242)</span></a>
          <a href="javascript:;"><span class="me-1">Drafts</span><span class="text-secondary">(17)</span></a>
          <a href="javascript:;"><span class="me-1">On Discount</span><span class="text-secondary">(88754)</span></a>
        </div>

        <div class="row g-3">
          <div class="col-auto">
            <div class="position-relative">
              <input class="form-control px-5" type="search" placeholder="Search Products">
              <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50 fs-5">search</span>
            </div>
          </div>
          <div class="col-auto flex-grow-1 overflow-auto">
            <div class="btn-group position-static">
              <div class="btn-group position-static">
                <button type="button" class="btn border btn-light dropdown-toggle px-4" data-bs-toggle="dropdown" aria-expanded="false">
                  Category
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                  <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                </ul>
              </div>
              <div class="btn-group position-static">
                <button type="button" class="btn border btn-light dropdown-toggle px-4" data-bs-toggle="dropdown" aria-expanded="false">
                  Vendor
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                  <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                </ul>
              </div>
              <div class="btn-group position-static">
                <button type="button" class="btn border btn-light dropdown-toggle px-4" data-bs-toggle="dropdown" aria-expanded="false">
                  Collection
                </button>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                  <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                </ul>
              </div>
            </div>  
          </div>

          <div class="col-auto">
            <div class="d-flex align-items-center gap-2 justify-content-lg-end">
               <button class="btn btn-light px-4"><i class="bi bi-box-arrow-right me-2"></i>Export</button>
               <a href="{{ route('AdminProductsCreate') }}" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-2"></i>Tambah Produk</a>
            </div>
          </div>
        </div><!--end row-->

         @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif
        
        <div class="card mt-4">
          <div class="card-body">
            <div class="product-table">
              <div class="table-responsive white-space-nowrap">
                 <table class="table align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>
                        <input class="form-check-input" type="checkbox">
                      </th>
                      <th>Product Name</th>
                      <th>Price</th>
                      <th>Category</th>
                      <th>Tags</th>
                      <th>Rating</th>
                      <th>Vendor</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                   </thead>
                   <tbody>
                     @foreach ($products as $product)
                     <tr>
                       <td>
                         <input class="form-check-input" type="checkbox">
                       </td>
                       <td>
                         <div class="d-flex align-items-center gap-3">
                           <div class="product-box">
                             <img src="{{ asset('storage/produk/' . $product->gambar) }}" alt="">
                           </div>
                           <div class="product-info">
                             <a href="javascript:;" class="product-title">{{ $product->nama }}</a>
                             <p class="mb-0 product-category">Brand : {{ $product->brand }}</p>
                           </div>
                         </div>
                       </td>
                       <td>Rp{{ number_format($product->harga, 0, ',', '.') }}</td>
                       <td>{{ $product->kategori }}</td>
                       <td>
                         <div class="product-tags">
                           <a href="javascript:;" class="btn-tags">{{ $product->tags }}</a>
                         </div>
                       </td>
                       <td>
                        <div class="product-rating"> 
                          <i class="bi bi-star-half text-warning me-2"></i><span>-</span>
                         </div>
                       </td>
                       <td>
                         <a href="javascript:;">{{ $product->vendor }}</a>
                       </td>
                       <td>
                         {{ $product->created_at->format('d M Y, H:i') }}
                       </td>
                       <td>
                         <div class="dropdown">
                           <button class="btn btn-sm btn-light border dropdown-toggle dropdown-toggle-nocaret" type="button" data-bs-toggle="dropdown">
                             <i class="bi bi-three-dots"></i>
                           </button>
                           <ul class="dropdown-menu">
                             <li><a class="dropdown-item" href="{{ route('AdminProductsEdit', $product->id) }}">Edit</a></li>
                             <li><a class="dropdown-item" href="{{ route('AdminProductsDelete', $product->id) }}" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a></li>
                           </ul>
                         </div>
                       </td>
                     </tr>
                     @endforeach

                   </tbody>
                 </table>
              </div>
            </div>
          </div>
        </div>
</main>
@endsection
