<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSparepart extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'lokasi_rak',
        'deskripsi',
        'status',
    ];

    public function sukuCadangs()
    {
        return $this->hasMany(SukuCadang::class);
    }
}