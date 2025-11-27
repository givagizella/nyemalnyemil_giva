<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit jika tidak sesuai dengan konvensi
    protected $table = 'produks';

    // Tentukan kolom yang dapat diisi (fillable)
    protected $fillable = [
        'gambar',
        'nama_produk',
        'harga',
        'stok',
    ];

   public function penjualan()
   {
    return $this->hasMany(Penjualan::class);
   }
}


