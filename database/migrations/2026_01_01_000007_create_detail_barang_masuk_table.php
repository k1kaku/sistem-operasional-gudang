<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_barang_masuk', function (Blueprint $table) {
            $table->id('detail_masuk_id');
            $table->foreignId('transaksi_masuk_id')->constrained('transaksi_masuk', 'transaksi_masuk_id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barang', 'barang_id')->onUpdate('cascade')->onDelete('restrict');
            $table->integer('jumlah_colly');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_barang_masuk');
    }
};
