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
                'kode_part' => 'required|unique:suku_cadangs,kode_part',
                'nama_part' => 'required',
                'kategori_sparepart_id' => 'required|exists:kategori_spareparts,id',
                'merk' => 'nullable|string',
                'stok' => 'required|integer|min:0',
                'satuan' => 'nullable|string',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
            ],
            [
                'kode_part.required' => 'Kode suku cadang wajib di input',
                'kode_part.unique' => 'Kode suku cadang sudah terdaftar',
                'nama_part.required' => 'Nama suku cadang wajib di input',
                'kategori_sparepart_id.required' => 'Kategori sparepart wajib dipilih',
                'kategori_sparepart_id.exists' => 'Kategori sparepart tidak valid',
                'merk.string' => 'Merk harus berupa teks',
                'stok.required' => 'Stok wajib di input',
                'stok.integer' => 'Stok harus berupa angka bulat',
                'stok.min' => 'Stok tidak boleh kurang dari 0',
                'satuan.string' => 'Satuan harus berupa teks',
                'harga_beli.required' => 'Harga beli wajib di input',
                'harga_beli.numeric' => 'Harga beli harus berupa angka',
                'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0',
                'harga_jual.required' => 'Harga jual wajib di input',
                'harga_jual.numeric' => 'Harga jual harus berupa angka',
                'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0',
            ]
        );

        SukuCadang::create($validated);

        return to_route('sukucadang.index')->withSuccess('Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       $sukuCadang = SukuCadang::findOrFail($id);

        return view('sukucadang.show', [
            'title' => 'Detail Suku Cadang',
            'sukuCadang' => $sukuCadang,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       $sukuCadang = SukuCadang::findOrFail($id);
        $kategoriSpareparts = KategoriSparepart::all();

        return view('sukucadang.edit', [
            'title' => 'Edit Suku Cadang',
            'sukuCadang' => $sukuCadang,
            'kategoriSpareparts' => $kategoriSpareparts,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $sukuCadang = SukuCadang::findOrFail($id);

        $validated = $request->validate(
            [
                'kode_part' => 'required|unique:suku_cadangs,kode_part,' . $sukuCadang->id,
                'nama_part' => 'required',
                'kategori_sparepart_id' => 'required|exists:kategori_spareparts,id',
                'merk' => 'nullable|string',
                'stok' => 'required|integer|min:0',
                'satuan' => 'nullable|string',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
            ],
            [
                'kode_part.required' => 'Kode suku cadang wajib di input',
                'kode_part.unique' => 'Kode suku cadang sudah terdaftar',
                'nama_part.required' => 'Nama suku cadang wajib di input',
                'kategori_sparepart_id.required' => 'Kategori sparepart wajib dipilih',
                'kategori_sparepart_id.exists' => 'Kategori sparepart tidak valid',
                'merk.string' => 'Merk harus berupa teks',
                'stok.required' => 'Stok wajib di input',
                'stok.integer' => 'Stok harus berupa angka bulat',
                'stok.min' => 'Stok tidak boleh kurang dari 0',
                'satuan.string' => 'Satuan harus berupa teks',
                'harga_beli.required' => 'Harga beli wajib di input',
                'harga_beli.numeric' => 'Harga beli harus berupa angka',
                'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0',
                'harga_jual.required' => 'Harga jual wajib di input',
                'harga_jual.numeric' => 'Harga jual harus berupa angka',
                'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0',
            ]
        );

        $sukuCadang->update($validated);

        return to_route('sukucadang.index')->withSuccess('Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       $sukuCadang = SukuCadang::findOrFail($id);
        $sukuCadang->delete();

        return to_route('sukucadang.index')->withSuccess('Data berhasil dihapus');
    }
}
