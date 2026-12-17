
@extends('admin.layouts.app')
@section('content')
<main>
       <!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">eCommerce</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="{{ route('AdminProducts') }}"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Product Details</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<a href="{{ route('AdminProductsEdit', $product->id) }}" class="btn btn-primary">Edit Produk</a>
							<a href="{{ route('AdminProducts') }}" class="btn btn-light">Kembali</a>
						</div>
					</div>
				</div>
				<!--end breadcrumb-->

        <div class="card">
          <div class="card-body">
              <div class="d-flex flex-lg-row flex-column align-items-start align-items-lg-center justify-content-between gap-3">
                 <div class="flex-grow-1">
                   <h4 class="fw-bold">{{ $product->nama }}</h4>
                   <p class="mb-0">Product ID : {{ $product->id }}</p>
                 </div>
                 <div class="overflow-auto">
                  <div class="btn-group position-static">
                    <a href="{{ route('AdminProductsEdit', $product->id) }}" class="btn btn-outline-primary px-4">
                      <i class="bi bi-pencil-square me-2"></i>Edit Produk
                    </a>
                  </div>
                </div>
              </div>
          </div>
        </div>

         <div class="row">
            <div class="col-12 col-lg-8 d-flex">
               <div class="card w-100">
                <div class="card-body">
                  <h5 class="mb-3 fw-bold">Product Information</h5>
                  <div class="product-table">
                    <div class="table-responsive white-space-nowrap">
                       <table class="table align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>Product Image</th>
                      <th>Product Name</th>
                      <th>Category</th>
                      <th>Brand</th>
                    </tr>
                   </thead>
                   <tbody>
                     <tr>
                       <td>
                         <div class="product-box">
                           <img src="{{ asset('storage/produk/' . $product->gambar) }}" alt="{{ $product->nama }}">
                         </div>
                       </td>
                       <td>{{ $product->nama }}</td>
                       <td>{{ $product->kategori }}</td>
                       <td>{{ $product->brand ?? '-' }}</td>
                     </tr>
                   </tbody>
                 </table>
                    </div>
                  </div>
                  <div class="mt-4">
                    <h6 class="fw-bold">Description</h6>
                    <p class="mb-0">{{ $product->deskripsi ?? '-' }}</p>
                  </div>
                </div>
               </div>
            </div>
            <div class="col-12 col-lg-4 d-flex">
              <div class="w-100">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title mb-4 fw-bold">Product Summary</h4>
                  <div>
                    <div class="d-flex justify-content-between">
                      <p class="fw-semi-bold">Price :</p>
                      <p class="fw-semi-bold">Rp{{ number_format($product->harga, 0, ',', '.') }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                      <p class="fw-semi-bold">Stock :</p>
                      <p class="fw-semi-bold">{{ $product->stok }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                      <p class="fw-semi-bold">Category :</p>
                      <p class="fw-semi-bold">{{ $product->kategori }}</p>
                    </div>
                    <div class="d-flex justify-content-between">
                      <p class="fw-semi-bold">Brand :</p>
                      <p class="fw-semi-bold">{{ $product->brand ?? '-' }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card">
                <div class="card-body">
                  <h4 class="card-title mb-4 fw-bold">Additional Information</h4>
                  <label class="form-label">SKU</label>
                  <p>{{ $product->sku ?? '-' }}</p>
                  <label class="form-label">Vendor</label>
                  <p>{{ $product->vendor ?? '-' }}</p>
                  <label class="form-label">Tags</label>
                  <p>{{ $product->tags ?? '-' }}</p>
                </div>
              </div>
            </div>
           </div>
         </div><!--end row-->

         <h5 class="fw-bold mb-4">Product Details</h5>
         <div class="card">
            <div class="card-body">
              <div class="row g-3 row-cols-1 row-cols-lg-3">
                <div class="col">
                  <div class="d-flex align-items-start gap-3 border p-3 rounded">
                    <div class="detail-icon fs-5">
                      <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="detail-info">
                       <p class="fw-bold mb-1">Product Name</p>
                       <p class="mb-0">{{ $product->nama }}</p>
                    </div>
                 </div>
                </div>

                <div class="col">
                  <div class="d-flex align-items-start gap-3 border p-3 rounded">
                    <div class="detail-icon fs-5">
                      <i class="bi bi-upc"></i>
                    </div>
                    <div class="detail-info">
                      <h6 class="fw-bold mb-1">SKU</h6>
                      <p class="mb-0">{{ $product->sku ?? '-' }}</p>
                    </div>
                  </div>
                </div>

                <div class="col">
                  <div class="d-flex align-items-start gap-3 border p-3 rounded">
                    <div class="detail-icon fs-5">
                      <i class="bi bi-shop"></i>
                    </div>
                    <div class="detail-info">
                      <h6 class="fw-bold mb-1">Vendor</h6>
                      <p class="mb-0">{{ $product->vendor ?? '-' }}</p>
                    </div>
                  </div>
                </div>

                <div class="col">
                  <div class="d-flex align-items-start gap-3 border p-3 rounded">
                    <div class="detail-icon fs-5">
                      <i class="bi bi-tags-fill"></i>
                    </div>
                    <div class="detail-info">
                      <h6 class="fw-bold mb-1">Tags</h6>
                      <p class="mb-0">{{ $product->tags ?? '-' }}</p>
                    </div>
                  </div>
                </div>

                <div class="col">
                  <div class="d-flex align-items-start gap-3 border p-3 rounded">
                    <div class="detail-icon fs-5">
                      <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div class="detail-info">
                      <h6 class="fw-bold mb-1">Created Date</h6>
                      <p class="mb-0">{{ $product->created_at->format('d M Y, H:i') }}</p>
                    </div>
                  </div>
                </div>

                <div class="col">
                  <div class="d-flex align-items-start gap-3 border p-3 rounded">
                    <div class="detail-icon fs-5">
                      <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="detail-info">
                      <h6 class="fw-bold mb-1">Last Updated</h6>
                      <p class="mb-0">{{ $product->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                  </div>
                </div>

              </div><!--end row-->
            </div>
         </div>
     </main>
@endsection