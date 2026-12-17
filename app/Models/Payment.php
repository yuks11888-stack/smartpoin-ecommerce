<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'transaction_id',
        'snap_token',
        'metode_pembayaran',
        'jumlah',
        'status',
        'qr_string',
        'qr_url',
        'expired_at',
        'paid_at',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    protected function casts(): array
    {
        return [
            'expired_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }
}
