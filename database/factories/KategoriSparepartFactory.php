<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KategoriSparepartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_kategori' => 'KAT-' . fake()->unique()->numberBetween(100, 999),
            'nama_kategori' => fake()->randomElement([
                'Sistem Pengereman',
                'Oli & Pelumas',
                'Filter Mesin',
                'Kelistrikan & Aki',
                'Suspensi & Kaki-Kaki',
                'Sistem Pendingin',
            ]),
            'lokasi_rak' => 'Rak ' . fake()->randomElement(['A1', 'A2', 'B1', 'B2', 'C1', 'C2']),
            'deskripsi' => fake()->randomElement([
                'Komponen suku cadang untuk perawatan rutin dan perbaikan kendaraan.',
                'Menyediakan berbagai part pengganti standar bengkel dengan kualitas terjamin.',
                'Digunakan untuk menjaga performa mesin dan keselamatan berkendara mobil.',
                'Bagian perlengkapan pendukung servis berkala dan penggantian komponen aus.',
            ]),
            'status' => fake()->randomElement(['Aktif', 'Aktif', 'Nonaktif']),
        ];
    }
}