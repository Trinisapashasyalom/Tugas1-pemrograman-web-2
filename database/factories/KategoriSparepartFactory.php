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
            'deskripsi' => fake()->sentence(6),
            'status' => fake()->randomElement(['Aktif', 'Aktif', 'Nonaktif']),
        ];
    }
}