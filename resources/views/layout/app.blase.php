<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMLAB RPL')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="font-bold text-xl">SIMLAB RPL</div>
            <div class="flex gap-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-200 transition">Dashboard</a>
                <a href="{{ route('barang.index') }}" class="hover:text-blue-200 transition">Data Barang</a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="py-8">
        @yield('content')
    </main>

</body>
</html>