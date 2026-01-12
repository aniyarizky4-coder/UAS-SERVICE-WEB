<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Register siswa
public function register(Request $request)
{
    // Validasi input dari request
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:siswas', // Pastikan email unik
        'password' => 'required|string|min:6',
    ]);

    // Log input yang diterima untuk debugging
    Log::info('Register request data:', $request->all());

    try {
        // Membuat siswa baru
        $siswa = Siswa::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Simpan log aktivitas
        ActivityLog::create([
            'siswa_id' => $siswa->id,
            'activity' => 'register',
            'details' => 'User registered with email: ' . $request->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        // Generate token JWT untuk siswa
        $token = JWTAuth::fromUser($siswa);

        // Response sukses dengan token
        return response()->json(['message' => 'Siswa berhasil terdaftar', 'token' => $token]);

    } catch (\Exception $e) {
        // Menangani kesalahan dan memberikan response error
        Log::error('Register failed', ['error' => $e->getMessage()]);
        return response()->json(['message' => 'Terjadi kesalahan saat melakukan register', 'error' => $e->getMessage()], 500);
    }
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

        ActivityLog::create([
            'siswa_id' =>  $siswa->id,
            'activity' => 'login_attempt',
            'details' => 'User attempted to login with email: ' . $request->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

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
        ActivityLog::create([
            'siswa_id' => auth()->user()->id,
            'activity' => 'logout',
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);
        return response()->json(['message' => 'Siswa berhasil logout']);
    }
}
