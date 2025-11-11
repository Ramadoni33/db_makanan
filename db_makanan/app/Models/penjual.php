<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penjual extends Model
{
    protected $fillable = ['name', 'username', 'email', 'diskon', 'tanggal'];
}
