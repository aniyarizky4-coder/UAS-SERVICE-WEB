<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function returnBook(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('buku_id', $id)->first();
        $today = now();
        $denda = 0;

        if ($peminjaman->tanggal_kembali < $today) {
            $denda = $today->diffInDays($peminjaman->tanggal_kembali) * 1000; // contoh denda per hari
        }

        $peminjaman->update(['denda' => $denda]);

        return response()->json(['denda' => $denda]);
    }
}
