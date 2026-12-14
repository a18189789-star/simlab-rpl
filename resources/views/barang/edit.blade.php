<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Data Barang</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="border p-2 rounded focus:outline-none focus:border-blue-500" required>

            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="border p-2 rounded focus:outline-none focus:border-blue-500" required>

            <select name="kategori_id" class="border p-2 rounded bg-white focus:outline-none focus:border-blue-500" required>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id', $barang->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>

            <textarea name="spesifikasi" class="border p-2 rounded focus:outline-none focus:border-blue-500">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Barang (Kosongkan jika tidak ingin mengubah)</label>
                @if ($barang->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $barang->foto) }}" alt="Foto {{ $barang->nama_barang }}" class="h-24 w-24 object-cover rounded border">
                    </div>
                @endif
                <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png,image/webp" class="border p-2 rounded w-full bg-white focus:outline-none focus:border-blue-500">
            </div>

            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" class="border p-2 rounded focus:outline-none focus:border-blue-500" required>

            <select name="kondisi" class="border p-2 rounded bg-white focus:outline-none focus:border-blue-500" required>
                <option value="Baik" {{ old('kondisi', $barang->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Rusak Ringan" {{ old('kondisi', $barang->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ old('kondisi', $barang->kondisi) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>

            <select name="status" class="border p-2 rounded bg-white focus:outline-none focus:border-blue-500" required>
                <option value="Tersedia" {{ old('status', $barang->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Dipinjam" {{ old('status', $barang->status) == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="Maintenance" {{ old('status', $barang->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>

            <div class="flex gap-2 mt-2">
                <a href="{{ route('barang.index') }}" class="bg-gray-500 text-white font-bold py-2 px-4 rounded hover:bg-gray-600 transition text-center w-1/3">Batal</a>
                <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition w-2/3">Perbarui Data</button>
            </div>
        </form>
    </div>
</body>
</html>a