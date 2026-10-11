<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SIMLAB RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-xl shadow-lg text-center max-w-lg">
        <h1 class="text-4xl font-extrabold text-blue-700 mb-4">SIMLAB RPL</h1>
        <p class="text-gray-600 mb-8">Sistem Informasi Manajemen Laboratorium Rekayasa Perangkat Lunak. Pilih menu di bawah untuk mulai mengelola inventaris.</p>
        
        <div class="flex justify-center gap-4">
            <a href="{{ route('barang.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                📦 Kelola Data Barang
            </a>
        </div>
    </div>
</body>
</html>