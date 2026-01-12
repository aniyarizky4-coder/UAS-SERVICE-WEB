<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Gunakan SimpleQRCode
use Illuminate\Support\Facades\Log;  // Untuk Logging debug

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        // Cek apakah ada buku
        $bukus = Buku::all();

        // Log aktivitas mengambil daftar buku
        Log::info('User viewed all books', ['user_id' => auth()->user()->id, 'ip_address' => request()->ip()]);

        // Menyimpan log aktivitas
        ActivityLog::create([
            'siswa_id' => auth()->user()->id,
            'activity' => 'Viewed All Books',
            'details' => 'User viewed all books list',
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        return response()->json($bukus);
    }

    // Menampilkan detail buku berdasarkan ID
    public function show($id)
    {
        // Mencari buku berdasarkan ID
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        // Log aktivitas melihat detail buku
        Log::info('User viewed book details', ['user_id' => auth()->user()->id, 'book_id' => $id, 'ip_address' => request()->ip()]);

        // Simpan log aktivitas
        ActivityLog::create([
            'siswa_id' => auth()->user()->id,
            'activity' => 'Viewed Book Details',
            'details' => 'User viewed book details for book ID ' . $id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        return response()->json($buku);
    }

    // Generate QR Code untuk buku
    public function generateQRCode($id)
    {
        // Mencari buku berdasarkan ID
        $buku = Buku::find($id);

        // Cek apakah buku ada
        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        try {
            // Menghasilkan QR Code dalam format SVG menggunakan SimpleQRCode
            $qrCode = QrCode::format('svg')->size(200)->generate('http://localhost:8000/api/pinjam-buku/' . $id);  // QR Code dalam format SVG

            // Menghapus XML declaration (jika ada) dan mengembalikan QR Code dalam format SVG
            $qrCode = preg_replace('/<\?xml.*?\?>/', '', $qrCode); // Menghapus XML declaration

            // Log aktivitas generate QR Code
            Log::info('User generated QR Code', ['siswa_id' => auth()->user()->id, 'book_id' => $id, 'ip_address' => request()->ip()]);

            // Simpan log aktivitas generate QR Code
            ActivityLog::create([
                'siswa_id' => auth()->user()->id,
                'activity' => 'Generated QR Code',
                'details' => 'User generated QR Code for book ID ' . $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->header('User-Agent'),
            ]);

            // Mengembalikan QR Code dalam format SVG
            return response($qrCode, 200)
                ->header('Content-Type', 'image/svg+xml'); // Set header sebagai SVG

        } catch (\Exception $e) {

            Log::error('Error generating QR code', ['error' => $e->getMessage(), 'siswa_id' => auth()->user()->id]);

            return response()->json(['message' => 'Terjadi kesalahan saat membuat QR Code', 'error' => $e->getMessage()], 500);
        }
    }

    // Menambahkan buku baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'stok' => 'required|integer|min:1',
        ]);

        // Menyimpan buku baru ke dalam database
        $buku = Buku::create([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'stok' => $request->stok,
        ]);

        // Log aktivitas menambahkan buku
        Log::info('User added a new book', ['user_id' => auth()->user()->id, 'book_id' => $buku->id, 'ip_address' => request()->ip()]);

        // Simpan log aktivitas menambahkan buku
        ActivityLog::create([
            'siswa_id' => auth()->user()->id,
            'activity' => 'Added New Book',
            'details' => 'User added a new book titled ' . $request->judul,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        // Mengembalikan response JSON
        return response()->json(['message' => 'Buku berhasil disimpan', 'buku' => $buku], 201);
    }

    // Memperbarui buku
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'stok' => 'required|integer|min:1',
        ]);

        // Mencari buku berdasarkan ID
        $buku = Buku::findOrFail($id);

        // Update data buku
        $buku->update([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'stok' => $request->stok,
        ]);

        // Log aktivitas mengupdate buku
        Log::info('User updated book', ['user_id' => auth()->user()->id, 'book_id' => $buku->id, 'ip_address' => request()->ip()]);

        // Simpan log aktivitas mengupdate buku
        ActivityLog::create([
            'siswa_id' => auth()->user()->id,
            'activity' => 'Updated Book',
            'details' => 'User updated book titled ' . $request->judul,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        // Mengembalikan response JSON
        return response()->json(['message' => 'Buku berhasil diperbarui', 'buku' => $buku], 200);
    }

    // Menghapus buku
    public function destroy($id)
    {
        // Mencari buku berdasarkan ID
        $buku = Buku::findOrFail($id);

        // Menghapus buku
        $buku->delete();

        // Log aktivitas menghapus buku
        Log::info('User deleted a book', ['user_id' => auth()->user()->id, 'book_id' => $buku->id, 'ip_address' => request()->ip()]);

        // Simpan log aktivitas menghapus buku
        ActivityLog::create([
            'siswa_id' => auth()->user()->id,
            'activity' => 'Deleted Book',
            'details' => 'User deleted book titled ' . $buku->judul,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        // Mengembalikan response JSON
        return response()->json(['message' => 'Buku berhasil dihapus'], 200);
    }
}
