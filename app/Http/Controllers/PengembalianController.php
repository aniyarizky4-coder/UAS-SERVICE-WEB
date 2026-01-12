<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PengembalianController extends Controller
{
    public function kembalikanBuku($id)
    {
        $user = auth('api')->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $peminjaman = Peminjaman::find($id);

        if (!$peminjaman) {
            return response()->json(['message' => 'Peminjaman tidak ditemukan'], 404);
        }

        if ($peminjaman->status == 'kembali') {
            return response()->json(['message' => 'Buku sudah dikembalikan'], 400);
        }

        $denda = 0;
        if ($peminjaman->tanggal_kembali < now()) {
            $daysLate = now()->diffInDays($peminjaman->tanggal_kembali);
            $denda = $daysLate * 500; // Denda 500 per hari keterlambatan
        }

        $buku = Buku::find($peminjaman->buku_id);
        $buku->increment('stok'); // Menambah stok buku kembali

        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan',
        ]);

        Log::info('Buku dikembalikan', [
            'siswa_id' => $user->id,
            'buku_id' => $peminjaman->buku_id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        ActivityLog::create([
            'siswa_id' => $user->id,
            'activity' => 'pengembalian_buku',
            'details' => 'Buku ID ' . $peminjaman->buku_id . ' berhasil dikembalikan.',
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        return response()->json([
            'message' => 'Buku berhasil dikembalikan',
            'denda' => $denda,
        ]);
    }
}
