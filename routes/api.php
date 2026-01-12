
<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController as ControllersPeminjamanController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengembalianController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api'); // Mengambil data user yang sedang login
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api'); // Logout


// Route untuk mendapatkan daftar buku
Route::middleware('auth:api')->get('/bukus', [BukuController::class, 'index']);

// Route untuk mendapatkan detail buku berdasarkan ID
Route::middleware('auth:api')->get('/buku/{id}', [BukuController::class, 'show']);

// Route untuk menyimpan buku baru
Route::middleware('auth:api')->post('/buku', [BukuController::class, 'store']);

// Route untuk menghapus buku
Route::middleware('auth:api')->delete('/buku/{id}', [BukuController::class, 'destroy']);

// Route untuk mengupdate buku
Route::middleware('auth:api')->put('/buku/{id}', [BukuController::class, 'update']);

// Route untuk menghasilkan QR Code untuk buku
Route::middleware('auth:api')->get('/generateQRCode/{id}', [BukuController::class, 'generateQRCode']);

// Route untuk peminjaman buku
Route::middleware('auth:api')->post('/pinjam-buku/{id}', [ControllersPeminjamanController::class, 'pinjamBuku']);

Route::middleware('auth:api')->post('/kembalikan-buku/{id}', [PengembalianController::class, 'kembalikanBuku']);

Route::middleware('auth:api')->get('/riwayat-peminjaman', [ControllersPeminjamanController::class, 'riwayatPeminjaman']);

Route::middleware('auth:api')->get('/activity-log', [ActivityLogController::class, 'index']);


