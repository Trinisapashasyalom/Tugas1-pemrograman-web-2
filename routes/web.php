<?php

use App\Http\Controllers\ServisMobilController;
use App\Http\Controllers\KategoriSparepartController;
use App\Http\Controllers\SukuCadangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/servis-mobil', [ServisMobilController::class, 'index'])
    ->name('servis-mobil.index');

Route::get('/servis-mobil/create', [ServisMobilController::class, 'create'])
    ->name('servis-mobil.create');

Route::post('/servis-mobil/store', [ServisMobilController::class, 'store'])
    ->name('servis-mobil.store');

Route::get('/servis-mobil/{servisMobil}', [ServisMobilController::class, 'show'])
    ->name('servismobil.show');

Route::get('/servis-mobil/{servismobil}/edit', [ServisMobilController::class, 'edit'])
    ->name('servis-mobil.edit');

Route::put('/servis-mobil/{servismobil}', [ServisMobilController::class, 'update'])
    ->name('servis-mobil.update');

Route::delete('/servis-mobil/{servismobil}', [ServisMobilController::class, 'destroy'])
    ->name('servis-mobil.destroy');

Route::resource('kategorisparepart', KategoriSparepartController::class);
Route::resource('sukucadang', SukuCadangController::class);