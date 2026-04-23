<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DaftarController;

Route::get('/', [BukuController::class, 'index']);
Route::get('/daftar', [DaftarController::class, 'register']);
Route::post('/resume', [DaftarController::class, 'kirim']);


//testing master template
Route::get('/master', function() {
   return view ('daftar');
});

Route::get('/detail', function() {
   return view ('detail');
});

Route::get('/test', function() {
   return view ('detail');
});