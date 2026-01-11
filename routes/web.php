<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

// Halaman utama atau root
Route::get('/', function () {
    return view('welcome');
});
