<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Register siswa
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:siswas',
            'password' => 'required|string|min:6',
        ]);

        // Membuat siswa baru
        $siswa = Siswa::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate token JWT
        $token = JWTAuth::fromUser($siswa);

        return response()->json(['message' => 'Siswa berhasil terdaftar', 'token' => $token]);
    }

    // Login siswa
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        // Cek kredensial siswa
        $siswa = Siswa::where('email', $request->email)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        // Generate token JWT
        $token = JWTAuth::fromUser($siswa);

        return response()->json(['message' => 'Siswa berhasil login', 'token' => $token]);
    }

    // Mendapatkan data siswa yang sedang login
    public function me()
    {
        return response()->json(auth()->user());
    }

    // Logout siswa
    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Siswa berhasil logout']);
    }
}
