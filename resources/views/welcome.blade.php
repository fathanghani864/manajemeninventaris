<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen py-12">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8">
            <h3 class="text-3xl font-bold mb-8 text-gray-900 dark:text-gray-100 border-b pb-4">✨ Daftar Produk</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach ($produk as $p)
                    <div class="group relative border rounded-2xl shadow-md overflow-hidden bg-white dark:bg-gray-700 hover:shadow-2xl transition transform hover:-translate-y-2">
                        
                        <!-- Gambar -->
                        <div class="relative">
                            <img src="{{ asset('storage/' . $p->gambar) }}" 
                                alt="{{ $p->nama_produk }}"
                                class="w-full h-64 object-cover transition duration-300 group-hover:scale-105">

                            <!-- Badge kategori -->
                            <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                {{ $p->kategori }}
                            </span>
                        </div>

                        <!-- Info Produk -->
                        <div class="p-5">
                            <h4 class="font-semibold text-lg text-gray-800 dark:text-gray-100 mb-1 truncate">
                                {{ $p->nama_produk }}
                            </h4>
                            <p class="text-sm text-gray-500 dark:text-gray-300 mb-2">Stok: 
                                <span class="font-medium {{ $p->stok > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $p->stok }}
                                </span>
                            </p>

                            <!-- Tombol -->
                            <div class="mt-4">
                                @if($p->stok > 0)
                                    <a href="{{ route('form.create') }}"
                                        class="block w-full text-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-lg shadow-md hover:from-blue-600 hover:to-blue-800 transition font-medium">
                                        📦 Pinjam Barang
                                    </a>
                                @else
                                    <span class="block w-full text-center px-4 py-2 bg-gray-300 text-red-600 font-semibold rounded-lg">
                                        ❌ Stok Habis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</body>
</html>
