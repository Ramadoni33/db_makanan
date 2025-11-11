<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class makanan extends Model
{
    protected $primaryKey = 'id_makanan';
    protected $fillable = ['nama_makanan', 'harga', 'stok'];
}
