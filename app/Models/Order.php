<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'produk_id',
        'nama_pemesan',
        'tipe_pesanan',
        'meja_id',
        'nomor_antrean',
        'jumlah',
        'total_harga',
        'catatan',
        'status',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function meja()
    {
        return $this->belongsTo(Meja::class, 'meja_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
