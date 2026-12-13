<?php

namespace Database\Seeders;

use App\Models\KategoriSparepart;
use Illuminate\Database\Seeder;

class KategoriSparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KategoriSparepart::factory(10)->create();
    }
}