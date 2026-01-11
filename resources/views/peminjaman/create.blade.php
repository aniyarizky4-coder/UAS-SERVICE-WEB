@extends('layout')

@section('content')
    <h2 class="text-xl font-bold mb-4">Form Peminjaman Buku</h2>

    <form action="{{ route('peminjaman.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-lg">
        @csrf
        <input type="hidden" name="id_buku" value="{{ $buku->id }}">

        <div class="mb-4">
            <label for="id_siswa" class="block text-sm font-semibold">ID Siswa</label>
            <input type="text" name="id_siswa" id="id_siswa" required class="w-full p-2 border border-gray-300 rounded mt-2">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
            Pinjam Buku
        </button>
    </form>
@endsection
