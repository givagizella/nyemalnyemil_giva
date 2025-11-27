<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Penjualan extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit jika tidak sesuai dengan konvensi
    protected $table = 'penjualans';

    // Tentukan kolom yang dapat diisi (fillable)
    protected $fillable = [
        'tanggal_penjualan',
        'nama_pelanggan',
        'nama_produk',
        'harga',
        'jumlah',
        'total_harga',
        'diskon'

    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
    
}
