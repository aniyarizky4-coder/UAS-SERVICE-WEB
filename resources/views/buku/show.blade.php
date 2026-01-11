@extends('layout')

@section('content')
    <h2 class="text-xl font-bold mb-4">Detail Buku</h2>

    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-2xl font-semibold">{{ $buku->judul }}</h3>
        <p class="text-gray-600">Pengarang: {{ $buku->pengarang }}</p>
        <p class="text-gray-500">Stok: {{ $buku->stok }}</p>

        <!-- Tampilkan QR Code -->
        <div class="mt-4">
            <h4 class="font-semibold">QR Code Buku:</h4>
            <!-- Menampilkan QR Code menggunakan SVG -->
            {!! $qrCode !!}
        </div>

        <!-- Form Peminjaman -->
        <div class="mt-6">
            <!-- Link untuk meminjam buku -->
            <a href="{{ route('pinjam-buku', $buku->id) }}" class="text-white bg-blue-500 px-4 py-2 rounded hover:bg-blue-700">
                Pinjam Buku
            </a>
        </div>
    </div>
@endsection
