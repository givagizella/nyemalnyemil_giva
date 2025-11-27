<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit jika tidak sesuai dengan konvensi
    protected $table = 'pelanggans';

    // Tentukan kolom yang dapat diisi (fillable)
    protected $fillable = [
        'nama_pelanggan',
        'alamat',
        'no_tlp',

    ];

   


}
