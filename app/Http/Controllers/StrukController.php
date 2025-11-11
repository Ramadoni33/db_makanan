<?php

namespace App\Http\Controllers;

use App\Models\detailpenjualan;
use Illuminate\Http\Request;

class StrukController extends Controller
{
    public function show($id)
    {
        $detailpenjualan = detailpenjualan::with('penjualan.barang')->findOrFail($id);
        return view('home.detailpenjualan.struk', compact('detailpenjualan'));
    }
}
