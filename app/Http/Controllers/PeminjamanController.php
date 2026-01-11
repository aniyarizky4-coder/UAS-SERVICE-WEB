<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Menyimpan data peminjaman buku
    public function pinjamBuku(Request $request, $id)
    {
        // Memastikan pengguna sudah login dengan JWT
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);  // Pengguna belum login
        }

        // Mencari buku berdasarkan ID
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        if ($buku->stok < 1) {
            return response()->json(['message' => 'Buku tidak tersedia'], 400);
        }

        // Menyimpan peminjaman buku
        $peminjaman = Peminjaman::create([
            'buku_id' => $buku->id,
            'siswa_id' => $user->id,  // Mengambil ID user yang login
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
        ]);

        // Mengurangi stok buku
        $buku->decrement('stok');

        return response()->json([
            'message' => 'Buku berhasil dipinjam',
            'peminjaman' => $peminjaman
        ]);
    }
}
