<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_penjualan');
             $table->string('nama_pelanggan');
              $table->string('nama_produk');
              $table->decimal('harga');
               $table->integer('diskon');
                $table->integer('jumlah');
                 $table->decimal('total_harga');
                 $table->decimal('bayar');
                 $table->decimal('kembalian');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
