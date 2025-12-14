<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory; // biar bisa dipakai factory kalau butuh seeding

    protected $fillable = [
        'nama_peminjam',
        'nama_produk',
        'tanggal_minjam',
        'tanggal_kembali',
    ];
}
