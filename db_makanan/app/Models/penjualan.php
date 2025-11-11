<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'name',
        'username',
        'email',
        'diskon',
        'tanggal',
    ];
}
