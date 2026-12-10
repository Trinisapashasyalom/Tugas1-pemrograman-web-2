<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SukuCadang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_sparepart_id',
        'kode_part',
        'nama_part',
        'merk',
        'stok',
        'satuan',
        'harga_beli',
        'harga_jual',
    ];

    public function kategoriSparepart()
    {
        return $this->belongsTo(KategoriSparepart::class);
    }
}