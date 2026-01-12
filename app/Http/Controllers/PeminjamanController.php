<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PeminjamanController extends Controller
{
    public function pinjamBuku(Request $request, $id)
    {
        // Karena route sudah pakai middleware auth:api,
        // user harusnya ada. Tapi tetap kita hard-check biar aman.
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized (token invalid / missing)',
            ], 401);
        }

        // Optional: validasi tambahan dari body (kalau kamu butuh)
        // $request->validate([...]);

        try {
            // Pakai transaksi biar stok & peminjaman konsisten
            $result = DB::transaction(function () use ($user, $id, $request) {
                // Lock row buku biar aman dari race condition
                $buku = Buku::where('id', $id)->lockForUpdate()->first();

                if (!$buku) {
                    return [
                        'ok' => false,
                        'status' => 404,
                        'payload' => ['message' => 'Buku tidak ditemukan'],
                    ];
                }

                if ((int)$buku->stok < 1) {
                    return [
                        'ok' => false,
                        'status' => 400,
                        'payload' => ['message' => 'Buku tidak tersedia (stok habis)'],
                    ];
                }

                // Cegah pinjam buku yang sama kalau masih dipinjam
                $existing = Peminjaman::where('siswa_id', $user->id)
                    ->where('buku_id', $buku->id)
                    ->where('status', 'dipinjam')
                    ->first();

                if ($existing) {
                    return [
                        'ok' => false,
                        'status' => 409,
                        'payload' => [
                            'message' => 'Kamu masih meminjam buku ini (belum dikembalikan).',
                            'peminjaman' => $existing,
                        ],
                    ];
                }

                $peminjaman = Peminjaman::create([
                    'buku_id' => $buku->id,
                    'siswa_id' => $user->id,
                    'tanggal_pinjam' => now(),
                    'tanggal_kembali' => now()->addDays(7),
                    'status' => 'dipinjam',
                ]);

                // Kurangi stok
                $buku->decrement('stok');

                return [
                    'ok' => true,
                    'status' => 201,
                    'payload' => [
                        'message' => 'Buku berhasil dipinjam',
                        'peminjaman' => $peminjaman,
                        'buku' => [
                            'id' => $buku->id,
                            'judul' => $buku->judul,
                            'stok_tersisa' => (int)$buku->stok, // stok setelah decrement
                        ],
                    ],
                ];
            });

            // Logging debug (ke storage/logs/laravel.log)
            Log::info('PINJAM_BUKU', [
                'siswa_id' => $user->id,
                'buku_id' => $id,
                'ok' => $result['ok'],
                'ip' => $request->ip(),
                'ua' => $request->userAgent(),
            ]);

            // Activity log (ke DB)
            ActivityLog::create([
                'siswa_id' => $user->id,
                'activity' => 'pinjam_buku',
                'details' => json_encode([
                    'buku_id' => (int)$id,
                    'result_ok' => $result['ok'],
                    'result_message' => $result['payload']['message'] ?? null,
                ]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json($result['payload'], $result['status']);
        } catch (\Throwable $e) {
            Log::error('PINJAM_BUKU_ERROR', [
                'siswa_id' => $user->id ?? null,
                'buku_id' => $id,
                'error' => $e->getMessage(),
            ]);

            ActivityLog::create([
                'siswa_id' => $user->id ?? null,
                'activity' => 'pinjam_buku_error',
                'details' => $e->getMessage(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses peminjaman',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/riwayat-peminjaman
     */
    public function riwayatPeminjaman(Request $request)
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        try {
            $riwayat = Peminjaman::with('buku') // pastikan relasi buku() ada di model Peminjaman
                ->where('siswa_id', $user->id)
                ->orderByDesc('tanggal_pinjam')
                ->get();

            Log::info('RIWAYAT_PEMINJAMAN', [
                'siswa_id' => $user->id,
                'count' => $riwayat->count(),
            ]);

            ActivityLog::create([
                'siswa_id' => $user->id,
                'activity' => 'lihat_riwayat_peminjaman',
                'details' => json_encode(['count' => $riwayat->count()]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json($riwayat, 200);
        } catch (\Throwable $e) {
            Log::error('RIWAYAT_PEMINJAMAN_ERROR', [
                'siswa_id' => $user->id ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil riwayat',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
