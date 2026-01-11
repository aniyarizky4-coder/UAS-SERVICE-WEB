<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.0.0/dist/tailwind.min.css">
</head>
<body class="font-roboto bg-gray-100">

    <div class="container mx-auto py-6">
        <header class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-blue-600">Perpustakaan</h1>
            <a href="{{ route('buku.index') }}" class="text-blue-500 hover:text-blue-700">Daftar Buku</a>
        </header>

        @yield('content')
    </div>

</body>
</html>
