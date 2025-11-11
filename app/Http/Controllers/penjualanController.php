<?php

namespace App\Http\Controllers;

use App\Models\penjualan;
use Illuminate\Http\Request;

class penjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualans = penjualan::with('barang')->get();
        return view('home.penjualan.index', compact('penjualans'));
    }

    public function bayar($id)
    {
        $penjualan = penjualan::findOrFail($id);

        // Simpan data ke detailpenjualan
        \App\Models\detailpenjualan::create([
            'penjualan_id' => $penjualan->id,
            'id_makanan' => $penjualan->id_makanan ?? 1, // Default ke 1 jika null
            'jumlah' => 1, // Asumsi jumlah 1, bisa disesuaikan
            'harga' => $penjualan->bayar,
            'diskon' => $penjualan->diskon,
            'total' => $penjualan->total,
        ]);

        return redirect()->route('detailpenjualan.index')->with('success', 'Pembayaran berhasil dan data disimpan ke detail penjualan.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = \App\Models\barang::all();
        return view('home.penjualan.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'bayar' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'id_makanan' => 'required|exists:barangs,id_makanan',
        ]);

        $data = $request->all();
        $data['total'] = $data['bayar'] - ($data['bayar'] * ($data['diskon'] / 100));

        penjualan::create($data);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penjualan = penjualan::findOrFail($id);
        return view('home.penjualan.show', compact('penjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = penjualan::findOrFail($id);
        $barangs = \App\Models\barang::all();
        return view('home.penjualan.edit', compact('penjualan', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'bayar' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'id_makanan' => 'required|exists:barangs,id_makanan',
        ]);

        $penjualan = penjualan::findOrFail($id);
        $data = $request->all();
        $data['total'] = $data['bayar'] - ($data['bayar'] * ($data['diskon'] / 100));
        $penjualan->update($data);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penjualan = penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }
}
