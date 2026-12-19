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
    'metode_pembayaran', // baru
    'uang_dibayar',      // baru
    'kembalian',         // baru
    'catatan',
    'status',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Relasi ke banyak menu (multi-item)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
