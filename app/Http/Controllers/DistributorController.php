<?php

namespace App\Http\Controllers;

use App\Http\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data dari tabel distributors
        $distributors = \App\Models\Distributor::all(); 

        // Memanggil file resources/views/distributor/index.blade.php
        return view('distributor.index', compact('distributors'));
    }

    /**
     * Show the form for creating a new resource.
        */
        public function create()
    {
        return view('distributor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_distributor' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required'
        ]);

        \App\Models\Distributor::create($request->all());

        return redirect()->route('distributor.index')->with('success', 'PT Distributor berhasil didaftarkan!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
