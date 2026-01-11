<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        Siswa::create([
            'nama' => 'Siswa 1',
            'email' => 'test@siswwa.com',
            'password' => bcrypt('password'),
        ]);
    }
}
