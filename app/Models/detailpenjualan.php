<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detailpenjualan extends Model
{
    protected $fillable = [
        'penjualan_id',
        'id_makanan',
        'jumlah',
        'harga',
        'diskon',
        'total',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga' => 'decimal:2',
    ];

    public function makanan()
    {
        return $this->belongsTo(barang::class, 'id_makanan', 'id_makanan');
    }

    public function penjualan()
    {
        return $this->belongsTo(penjualan::class);
    }
}
