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
        return view('kategorisparepart.create', [
            'title' => 'Tambah Kategori Sparepart',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'kode_kategori' => 'required|unique:kategori_spareparts,kode_kategori',
                'nama_kategori' => 'required',
                'lokasi_rak' => 'required',
                'deskripsi' => 'nullable',
                'status' => 'required|in:Aktif,Nonaktif',
            ],
            [
                'kode_kategori.required' => 'Kode kategori wajib di input',
                'kode_kategori.unique' => 'Kode kategori sudah terdaftar',
                'nama_kategori.required' => 'Nama kategori wajib di input',
                'lokasi_rak.required' => 'Lokasi rak wajib di input',
                'status.required' => 'Status wajib dipilih',
            ]
        );

        KategoriSparepart::create($validated);

        return to_route('kategorisparepart.index')->withSuccess('Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriSparepart $kategoriSparepart)
    {
        return view('kategorisparepart.show', [
            'title' => 'Detail Kategori Sparepart',
            'kategoriSparepart' => $kategoriSparepart,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriSparepart $kategoriSparepart)
    {
        return view('kategorisparepart.edit', [  
                      'title' => 'Edit Kategori Sparepart',            
                      'kategoriSparepart' => $kategoriSparepart,        
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriSparepart $kategoriSparepart)
    {
        $validated = $request->validate(           
             [                
                'kode_kategori' => 'required|unique:kategori_spareparts,kode_kategori,' . $kategoriSparepart->id,                
                'nama_kategori' => 'required',                
                'lokasi_rak' => 'required',                
                'deskripsi' => 'nullable',               
                 'status' => 'required|in:Aktif,Nonaktif',            
                 ],            
            [                
                'kode_kategori.required' => 'Kode kategori wajib di input',                
                'kode_kategori.unique' => 'Kode kategori sudah terdaftar',                
                'nama_kategori.required' => 'Nama kategori wajib di input',                
                'lokasi_rak.required' => 'Lokasi rak wajib di input',                
                'status.required' => 'Status wajib dipilih',            
            ]        
        );        
        $kategoriSparepart->update($validated);        
        return to_route('kategorisparepart.index')->withSuccess('Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriSparepart $kategoriSparepart)
    {
        $kategoriSparepart->delete();

        return to_route('kategorisparepart.index')->withSuccess('Data berhasil dihapus');
    }
}