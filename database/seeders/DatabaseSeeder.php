<?php

namespace Database\Seeders;

use App\Models\KategoriSparepart;
use App\Models\ServisMobil;
use App\Models\SukuCadang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ServisMobil::factory(10)->create();
        KategoriSparepart::factory(10)->create();
        SukuCadang::factory(25)->create();
    }
}