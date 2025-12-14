<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block">Nama Produk</label>
                            <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block">Kategori</label>
                            <input type="text" name="kategori" value="{{ $produk->kategori }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block">Stok</label>
                            <input type="number" name="stok" value="{{ $produk->stok }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div class="mb-4">
                            <label class="block">Gambar Produk</label>
                            <input type="file" name="gambar" class="w-full">
                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                class="w-32 mt-2">
                        </div>

                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('dashboard') }}"
                                class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Update</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>