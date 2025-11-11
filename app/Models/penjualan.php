<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penjualan extends Model
{
    protected $fillable = [
        'tanggal',
        'bayar',
        'diskon',
        'total',
        'id_makanan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'bayar' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function barang()
    {
        return $this->belongsTo(barang::class, 'id_makanan', 'id_makanan');
    }

    public function detailpenjualans()
    {
        return $this->hasMany(detailpenjualan::class);
    }
}
