<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Produk::create([
            'gambar'=>'burger.jpg',
            'nama_produk' => 'burger',
            'harga' => 200000,
            'stok' => 30,
        ]);
    }
}
