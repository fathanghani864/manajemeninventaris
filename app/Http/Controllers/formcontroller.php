<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Produk;
use Illuminate\Http\Request;

class FormController extends Controller
{
    /**
     * Daftar semua peminjaman.
     */
    public function index()
    {
        $form = Form::all();
        return view('form.index', compact('form'));
    }

    /**
     * Tampilkan form buat peminjaman.
     */
    public function create()
    {
        $produk = Produk::where('stok', '>', 0)->get(); // hanya produk yang masih ada stok
        return view('form.create', compact('produk'));
    }

    /**
     * Simpan data peminjaman.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'nama_produk' => 'required|string|max:255',
            'tanggal_minjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_minjam',
        ]);

        Form::create($validated);

        return redirect()->route('form.index')->with('success', '🎉 Terima kasih! Peminjaman berhasil disimpan.');
    }
}
