<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'nomor_pesanan',
        'nama_depan',
        'nama_belakang',
        'nama_perusahaan',
        'negara',
        'alamat_lengkap',
        'kode_pos',
        'kota',
        'email',
        'nomor_telepon',
        'buat_akun',
        'subtotal',
        'total',
        'metode_pembayaran',
        'status_pembayaran',
        'status_pesanan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // kurangi stok produk sesuai isi pesanan (stok tidak akan kurang dari 0)
    // dipanggil satu kali saja, yaitu saat status pembayaran berubah jadi Berhasil
    public function kurangiStok()
    {
        foreach ($this->orderItems as $item) {
            Product::where('id', $item->product_id)
                ->update(['stok' => DB::raw('GREATEST(stok - ' . (int) $item->jumlah . ', 0)')]);
        }
    }
}