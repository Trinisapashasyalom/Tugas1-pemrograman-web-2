<?php

namespace Database\Factories;

use App\Models\KategoriSparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

class SukuCadangFactory extends Factory
{
    public function definition(): array
    {
        $hargaBeli = fake()->numberBetween(35, 450) * 1000;

        return [
            'kategori_sparepart_id' => KategoriSparepart::inRandomOrder()->first()?->id ?? KategoriSparepart::factory(),
            'kode_part' => 'SP-' . fake()->unique()->numberBetween(1000, 9999),
            'nama_part' => fake()->randomElement([
                'Kampas Rem Depan',
                'Oli Mesin Sintetik 4L',
                'Filter Oli Mesin',
                'Aki Kering 45Ah',
                'Busi Iridium',
                'Shockbreaker Depan',
                'Filter Udara Kabin',
                'V-Belt Alternator',
            ]),
            'merk' => fake()->randomElement(['Denso', 'Bosch', 'Kayaba', 'Aisin', 'GS Astra', 'Shell', 'NGK']),
            'stok' => fake()->numberBetween(5, 60),
            'satuan' => fake()->randomElement(['Pcs', 'Liter', 'Set', 'Botol']),
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaBeli + (fake()->numberBetween(15, 75) * 1000),
        ];
    }
}