<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Daftarkan semua kolom agar bisa diisi data
    protected $fillable = ['kode_barang', 'nama_barang', 'stok', 'harga'];
}