<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Pelanggan::create([
            'nama_pelanggan'=>'jenni',
            'alamat' => 'seoul',
            'no_tlp' => '089736276',

        ]);
    }
}
