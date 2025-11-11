<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $table = 'barangs';
    protected $primaryKey = 'id_makanan';
    protected $fillable = ['nama_makanan', 'harga', 'stok'];
}
