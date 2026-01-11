
<?php
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController as ControllersPeminjamanController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api'); // Mengambil data user yang sedang login
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api'); // Logout


// Route untuk mendapatkan daftar buku
Route::get('/bukus', [BukuController::class, 'index']);

// Route untuk mendapatkan detail buku berdasarkan ID
Route::get('/buku/{id}', [BukuController::class, 'show']);

// Route untuk menyimpan buku baru
Route::post('/buku', [BukuController::class, 'store']);

// Route untuk menghapus buku
Route::delete('/buku/{id}', [BukuController::class, 'destroy']);

// Route untuk mengupdate buku
Route::put('/buku/{id}', [BukuController::class, 'update']);

// Route untuk menghasilkan QR Code untuk buku
Route::get('/generateQRCode/{id}', [BukuController::class, 'generateQRCode']);

// Route untuk peminjaman buku
Route::middleware('auth:sanctum')->post('/pinjam-buku/{id}', [ControllersPeminjamanController   ::class, 'pinjamBuku']);
