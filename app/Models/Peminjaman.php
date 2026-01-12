<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamen';

    protected $fillable = [
        'siswa_id',
        'buku_id',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
        'denda',
    ];
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}
