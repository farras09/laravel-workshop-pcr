<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MahasiswaController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/view', function(){
    return view('view');
});
Route::get('/page', [PageController::class, 'lihat']);
Route::resource('mahasiswa', MahasiswaController::class);
// GET route::get('mahasiswa'),
// POST route::post('mahasiswa'),
// UPDATE route::put('mahasiswa/{id}'),
// DELETE route::delete('mahasiswa/{id}')
