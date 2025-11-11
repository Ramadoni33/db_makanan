<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjual;

class penjualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjual = Penjual::all();
        return view('penjual.index', compact('penjual'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penjual.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:penjuals',
            'email' => 'required|string|email|max:255|unique:penjuals',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'tanggal' => 'nullable|date',
        ]);

        Penjual::create($request->all());

        return redirect()->route('penjual.index')->with('success', 'Penjual created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjual = Penjual::findOrFail($id);
        return view('penjual.edit', compact('penjual'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:penjuals,username,' . $id,
            'email' => 'required|string|email|max:255|unique:penjuals,email,' . $id,
            'diskon' => 'nullable|numeric|min:0|max:100',
            'tanggal' => 'nullable|date',
        ]);

        $penjual = Penjual::findOrFail($id);
        $penjual->update($request->all());

        return redirect()->route('penjual.index')->with('success', 'Penjual updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penjual = Penjual::findOrFail($id);
        $penjual->delete();

        return redirect()->route('penjual.index')->with('success', 'Penjual deleted successfully.');
    }
}
