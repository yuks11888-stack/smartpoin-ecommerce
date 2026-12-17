<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
        'harga',
        'stok',
        'kategori',
        'tags',
        'vendor',
        'brand',
        'sku',
        'warna',
        'varian',
    ];

    // pilihan warna disimpan satu kolom dipisah koma, ini mengubahnya jadi array
    public function daftarWarna()
    {
        return $this->pecahPilihan($this->warna);
    }

    public function daftarVarian()
    {
        return $this->pecahPilihan($this->varian);
    }

    private function pecahPilihan($teks)
    {
        if (!$teks) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $teks))));
    }
}
