<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-lg">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Formulir Peminjaman Barang</h1>

        {{-- Form --}}
        <form action="{{ route('form.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Nama Peminjam --}}
            <div>
                <label for="nama_peminjam" class="block font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" id="nama_peminjam" name="nama_peminjam" placeholder="Masukkan nama"
                    class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500" required>
            </div>

            {{-- Nama Produk --}}
            <div>
                <label for="nama_produk" class="block font-semibold text-gray-700 mb-2">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" placeholder="Nama Produk"
                    class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500" required>
            </div>

            {{-- Tanggal Minjam --}}
            <div>
                <label for="tanggal_minjam" class="block font-semibold text-gray-700 mb-2">Tanggal Pinjam</label>
                <input type="date" id="tanggal_minjam" name="tanggal_minjam"
                    class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500" required>
            </div>

            {{-- Tanggal Kembali --}}
            <div>
                <label for="tanggal_kembali" class="block font-semibold text-gray-700 mb-2">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                    class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500" required>
            </div>

            {{-- Tombol Submit --}}
            <div class="flex justify-end space-x-3">
                <a href="{{ url('/') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Pinjam</button>
            </div>
        </form>
    </div>

</body>

</html>