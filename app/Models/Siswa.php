<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Siswa extends Authenticatable implements JWTSubject
{
    use HasFactory;
    protected $fillable = [
        'nama',
        'email',
        'password',
    ];
    // Menentukan apa yang digunakan untuk membuat token JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Menentukan klaim tambahan untuk token JWT
    public function getJWTCustomClaims()
    {
        return [];
    }
}
