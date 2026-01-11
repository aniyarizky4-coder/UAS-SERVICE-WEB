<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run()
    {
        Buku::create([
            'judul' => 'Pemrograman Web untuk Pemula',
            'pengarang' => 'John Doe',
            'stok' => 10,
        ]);

        Buku::create([
            'judul' => 'Laravel dari Nol',
            'pengarang' => 'Jane Smith',
            'stok' => 5,
        ]);

        Buku::create([
            'judul' => 'Mastering PHP',
            'pengarang' => 'Albert Einstein',
            'stok' => 7,
        ]);

        Buku::create([
            'judul' => 'JavaScript untuk Developer',
            'pengarang' => 'Steve Jobs',
            'stok' => 3,
        ]);
    }
}
