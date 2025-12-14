<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar peminjam') }}
        </h2>
    </x-slot>

    <body class="bg-gray-100 dark:bg-gray-900 min-h-screen py-10">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8">

                <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 border-b pb-4">
                    📋 Daftar Peminjaman
                </h2>

                {{-- Notifikasi sukses --}}
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tombol tambah --}}
                <div class="mb-6">
                    <a href="{{ route('form.create') }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                        ➕ Tambah Peminjaman
                    </a>
                </div>

                {{-- Tabel data --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 dark:border-gray-700 rounded-lg">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-2 border">Nama Peminjam</th>
                                <th class="px-4 py-2 border">Nama Produk</th>
                                <th class="px-4 py-2 border">Tanggal Minjam</th>
                                <th class="px-4 py-2 border">Tanggal Kembali</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 dark:text-gray-300">
                            @forelse ($form as $f)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-2 border">{{ $f->nama_peminjam }}</td>
                                    <td class="px-4 py-2 border">{{ $f->nama_produk }}</td>
                                    <td class="px-4 py-2 border">{{ $f->tanggal_minjam }}</td>
                                    <td class="px-4 py-2 border">{{ $f->tanggal_kembali }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center px-4 py-6 text-gray-500">
                                        Belum ada data peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

</x-app-layout>