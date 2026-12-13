<?php

namespace App\Http\Controllers;

use App\Models\KategoriSparepart;
use Illuminate\Http\Request;

class KategoriSparepartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kategorisparepart.index', [
            'title' => 'Kategori Sparepart',
            'kategoriSpareparts' => KategoriSparepart::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriSparepart $kategoriSparepart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriSparepart $kategoriSparepart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriSparepart $kategoriSparepart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriSparepart $kategoriSparepart)
    {
        //
    }
}