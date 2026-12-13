<?php

namespace App\Http\Controllers;

use App\Models\KategoriSparepart;
use App\Models\SukuCadang;
use Illuminate\Http\Request;

class SukuCadangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('sukucadang.index', [
            'title' => 'Suku Cadang',
            'sukuCadangs' => SukuCadang::with('kategoriSparepart')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sukucadang.create', [
            'title' => 'Tambah Suku Cadang',
            'kategoriSpareparts' => KategoriSparepart::orderBy('nama_kategori')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'kode_suku_cadang' => 'required|unique:suku_cadangs,kode_suku_cadang',
                'nama_suku_cadang' => 'required',
                'kategori_sparepart_id' => 'required|exists:kategori_spareparts,id',
                'stok' => 'required|integer|min:0',
                'harga' => 'required|numeric|min:0',
            ],
            [
                'kode_suku_cadang.required' => 'Kode suku cadang wajib di input',
                'kode_suku_cadang.unique' => 'Kode suku cadang sudah terdaftar',
                'nama_suku_cadang.required' => 'Nama suku cadang wajib di input',
                'kategori_sparepart_id.required' => 'Kategori sparepart wajib dipilih',
                'kategori_sparepart_id.exists' => 'Kategori sparepart tidak valid',
                'stok.required' => 'Stok wajib di input',
                'stok.integer' => 'Stok harus berupa angka bulat',
                'stok.min' => 'Stok tidak boleh kurang dari 0',
                'harga.required' => 'Harga wajib di input',
                'harga.numeric' => 'Harga harus berupa angka',
                'harga.min' => 'Harga tidak boleh kurang dari 0',
            ]
        );

        SukuCadang::create($validated);

        return to_route('sukucadang.index')->withSuccess('Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(SukuCadang $sukuCadang)
    {
        $sukuCadang->load('kategoriSparepart');

        return view('sukucadang.show', [
            'title' => 'Detail Suku Cadang',
            'sukuCadang' => $sukuCadang,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SukuCadang $sukuCadang)
    {
        return view('sukucadang.edit', [
            'title' => 'Edit Suku Cadang',
            'sukuCadang' => $sukuCadang,
            'kategoriSpareparts' => KategoriSparepart::orderBy('nama_kategori')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SukuCadang $sukuCadang)
    {
        $validated = $request->validate(
            [
                'kode_suku_cadang' => 'required|unique:suku_cadangs,kode_suku_cadang,' . $sukuCadang->id,
                'nama_suku_cadang' => 'required',
                'kategori_sparepart_id' => 'required|exists:kategori_spareparts,id',
                'stok' => 'required|integer|min:0',
                'harga' => 'required|numeric|min:0',
            ],
            [
                'kode_suku_cadang.required' => 'Kode suku cadang wajib di input',
                'kode_suku_cadang.unique' => 'Kode suku cadang sudah terdaftar',
                'nama_suku_cadang.required' => 'Nama suku cadang wajib di input',
                'kategori_sparepart_id.required' => 'Kategori sparepart wajib dipilih',
                'kategori_sparepart_id.exists' => 'Kategori sparepart tidak valid',
                'stok.required' => 'Stok wajib di input',
                'stok.integer' => 'Stok harus berupa angka bulat',
                'stok.min' => 'Stok tidak boleh kurang dari 0',
                'harga.required' => 'Harga wajib di input',
                'harga.numeric' => 'Harga harus berupa angka',
                'harga.min' => 'Harga tidak boleh kurang dari 0',
            ]
        );

        $sukuCadang->update($validated);

        return to_route('sukucadang.index')->withSuccess('Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SukuCadang $sukuCadang)
    {
        $sukuCadang->delete();

        return to_route('sukucadang.index')->withSuccess('Data berhasil dihapus');
    }
}