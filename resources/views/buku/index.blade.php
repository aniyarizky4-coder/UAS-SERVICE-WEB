@extends('layout')

@section('content')
    <h2 class="text-xl font-bold mb-4">Daftar Buku yang Tersedia</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($bukus as $buku)
            <div class="bg-white p-4 rounded-lg shadow-lg">
                <h3 class="text-lg font-semibold">{{ $buku->judul }}</h3>
                <p class="text-gray-600">Pengarang: {{ $buku->pengarang }}</p>
                <p class="text-gray-500">Stok: {{ $buku->stok }}</p>

                <a href="{{ route('buku.show', $buku->id) }}" class="text-blue-500 hover:text-blue-700 mt-4 inline-block">
                    Lihat Detail dan QR Code
                </a>
            </div>
        @endforeach
    </div>
@endsection
