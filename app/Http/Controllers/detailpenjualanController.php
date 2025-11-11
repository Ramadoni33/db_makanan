<?php

namespace App\Http\Controllers;

use App\Models\detailpenjualan;
use App\Models\makanan;
use Illuminate\Http\Request;

class detailpenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detailpenjualans = detailpenjualan::with('makanan')->get();
        return view('home.detailpenjualan.index', compact('detailpenjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $makanans = makanan::all();
        return view('home.detailpenjualan.create', compact('makanans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_makanan' => 'required|exists:makanans,id_makanan',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
        ]);

        $data = $request->all();
        $data['total'] = ($request->harga * $request->jumlah) - (($request->harga * $request->jumlah) * ($request->diskon ?? 0) / 100);

        detailpenjualan::create($data);

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detailpenjualan = detailpenjualan::with('makanan')->findOrFail($id);
        return view('home.detailpenjualan.show', compact('detailpenjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detailpenjualan = detailpenjualan::findOrFail($id);
        $makanans = makanan::all();
        return view('home.detailpenjualan.edit', compact('detailpenjualan', 'makanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_makanan' => 'required|exists:makanans,id_makanan',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
        ]);

        $data = $request->all();
        $data['total'] = ($request->harga * $request->jumlah) - (($request->harga * $request->jumlah) * ($request->diskon ?? 0) / 100);

        $detailpenjualan = detailpenjualan::findOrFail($id);
        $detailpenjualan->update($data);

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detailpenjualan = detailpenjualan::findOrFail($id);
        $detailpenjualan->delete();

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil dihapus.');
    }
}
