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
