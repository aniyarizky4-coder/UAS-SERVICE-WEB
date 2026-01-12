<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;

class PeminjamanSeeder extends Seeder
{
    public function run()
    {
        $siswa = Siswa::first();
        $buku = Buku::first();

        Peminjaman::create([
            'siswa_id' => $siswa->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam',
            'tanggal_kembali' => now()->addDays(7),
            'denda' => 0,
        ]);
    }
}
