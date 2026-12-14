<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'nama_penerima',
        'alamat',
        'kota',
        'kode_pos',
        'email',
        'telepon',
        'total',
        'status',
        'snap_token',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
