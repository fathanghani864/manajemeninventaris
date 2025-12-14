<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    use HasFactory;

    // Perbaikan: Menambahkan properti $table untuk menentukan nama tabel secara eksplisit
    protected $table = 'produk';

    protected $fillable = [
        "nama_produk",
        "kategori",
        "stok",
        "gambar"
    ];
}
