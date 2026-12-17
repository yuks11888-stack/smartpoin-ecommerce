{{-- Isi form produk, dipakai bersama oleh halaman tambah dan edit produk.
     $product berisi data produk saat edit, dan kosong saat tambah. --}}
@php
    $product = $product ?? null;
@endphp
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <h5 class="mb-3">Nama Produk</h5>
                    <input type="text" class="form-control" placeholder="Contoh: Samsung Galaxy S24 Ultra" name="nama" value="{{ old('nama', $product->nama ?? '') }}">
                </div>
                <div class="mb-4">
                    <h5 class="mb-3">Deskripsi Produk</h5>
                    <textarea class="form-control" cols="4" rows="6" placeholder="Tulis deskripsi dan spesifikasi produk" name="deskripsi">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                </div>
                <div class="mb-4">
                    <h5 class="mb-3">Gambar Produk</h5>
                    <input type="file" class="form-control" name="gambar" accept=".jpg, .png, image/jpeg, image/png">
                    @if ($product)
                        <img src="{{ asset('storage/produk/' . $product->gambar) }}" width="100" class="mt-2">
                        <p class="text-muted mb-0">Kosongkan jika gambar tidak diganti.</p>
                    @endif
                </div>
                <div class="mb-0">
                    <h5 class="mb-3">Harga dan Stok</h5>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Harga (Rp)</label>
                            <input class="form-control" type="number" min="0" placeholder="Contoh: 5499000" name="harga" value="{{ old('harga', $product->harga ?? '') }}">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label">Stok (unit)</label>
                            <input class="form-control" type="number" min="0" placeholder="Jumlah stok" name="stok" value="{{ old('stok', $product->stok ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('AdminProducts') }}" class="btn btn-danger px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Kategori</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="kategori" class="form-select">
                            @foreach (['Smartphone', 'Laptop & Komputer', 'Tablet', 'Smartwatch', 'Audio & Headphone', 'Aksesoris Gadget', 'Kamera', 'Gaming'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori', $product->kategori ?? '') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Tags</label>
                        <input type="text" class="form-control" placeholder="Contoh: Android, 5G, Flagship" name="tags" value="{{ old('tags', $product->tags ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Vendor</label>
                        <input type="text" class="form-control" placeholder="Nama pemasok" name="vendor" value="{{ old('vendor', $product->vendor ?? '') }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Detail Produk</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Brand</label>
                        <input type="text" class="form-control" placeholder="Contoh: Samsung" name="brand" value="{{ old('brand', $product->brand ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">SKU</label>
                        <input type="text" class="form-control" placeholder="Kode produk" name="sku" value="{{ old('sku', $product->sku ?? '') }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Pilihan Pembeli</h5>
                <p class="text-muted">Isi jika produk punya pilihan (HP, laptop, tablet). Pisahkan dengan koma. Kosongkan untuk produk tanpa pilihan seperti headset atau casing.</p>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">Warna</label>
                        <input type="text" class="form-control" placeholder="Hitam, Putih, Biru" name="warna" value="{{ old('warna', $product->warna ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">RAM / Penyimpanan</label>
                        <input type="text" class="form-control" placeholder="8GB/128GB, 12GB/256GB" name="varian" value="{{ old('varian', $product->varian ?? '') }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
