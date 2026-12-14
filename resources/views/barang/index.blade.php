<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Inventaris Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Inventaris Laboratorium</h1>
            <a href="{{ route('barang.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-bold transition">+ Tambah Barang</a>
        </div>
        
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Foto</th>
                        <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Kode</th>
                        <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Nama Barang</th>
                        <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Kategori</th>
                        <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Stok</th>
                        <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="py-2 px-4 border-b text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 px-4 border-b text-sm">
                            @if ($barang->foto)
                                <img src="{{ asset('storage/' . $barang->foto) }}" alt="Foto {{ $barang->nama_barang }}" class="h-12 w-12 object-cover rounded border">
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b text-sm">{{ $barang->kode_barang }}</td>
                        <td class="py-2 px-4 border-b text-sm font-medium">{{ $barang->nama_barang }}</td>
                        <td class="py-2 px-4 border-b text-sm">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                        <td class="py-2 px-4 border-b text-sm">{{ $barang->stok }}</td>
                        <td class="py-2 px-4 border-b text-sm">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">{{ $barang->status }}</span>
                        </td>
                        <td class="py-2 px-4 border-b text-sm text-center">
                            <a href="{{ route('barang.edit', $barang->id) }}" class="text-yellow-600 hover:underline mr-2">Edit</a>
                            
                            <!-- Form khusus untuk fitur hapus agar aman -->
                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">Belum ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>