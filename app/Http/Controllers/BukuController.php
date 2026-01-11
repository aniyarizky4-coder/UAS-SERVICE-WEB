<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Gunakan SimpleQRCode

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $bukus = Buku::all();
        return response()->json($bukus);
    }

    // Menampilkan detail buku berdasarkan ID
    public function show($id)
    {
        // Mencari buku berdasarkan ID
        $buku = Buku::find($id);

        // Jika buku tidak ditemukan
        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        // Mengembalikan data buku dalam format JSON
        return response()->json($buku);
    }


    // Generate QR Code untuk buku
    public function generateQRCode($id)
    {
        // Mencari buku berdasarkan ID
        $buku = Buku::find($id);

        // Jika buku tidak ditemukan
        if (!$buku) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        try {
            // Menghasilkan QR Code dalam format SVG tanpa XML declaration
            $qrCode = QrCode::format('svg')->size(200)->generate('id_buku=' . $id);  // QR Code dalam format SVG

            // Menghapus XML declaration (jika ada)
            $qrCode = preg_replace('/<\?xml.*?\?>/', '', $qrCode); // Menghapus XML declaration dari SVG

            // Mengembalikan QR Code dalam format SVG dengan header
            return response($qrCode, 200)
                ->header('Content-Type', 'image/svg+xml'); // Set header sebagai SVG
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat membuat QR Code', 'error' => $e->getMessage()], 500);
        }
    }




    // Menampilkan form untuk menambah buku baru
    public function create()
    {
        return view('buku.create');
    }

    // Menyimpan buku baru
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

        // Mengembalikan response JSON
        return response()->json(['message' => 'Buku berhasil diperbarui', 'buku' => $buku], 200);
    }

    // Menghapus buku
    public function destroy($id)
    {
        Buku::findOrFail($id)->delete();
        return response()->json(['message' => 'Buku berhasil dihapus'], 200);
    }
}
