<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    // Seed user utama
    User::updateOrCreate(
        ['username' => 'givagzlla'],
        [
            'name' => 'givaa',
            'password' => bcrypt('120820'),
        ]
    );

    $this->call(ProdukSeeder::class);
     $this->call(PenjualanSeeder::class);
    $this->call(PelangganSeeder::class);

}

}
