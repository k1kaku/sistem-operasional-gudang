<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_barang_keluar', function (Blueprint $table) {
            $table->id('detail_keluar_id');
            $table->foreignId('transaksi_keluar_id')->constrained('transaksi_keluar', 'transaksi_keluar_id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('detail_masuk_id')->constrained('detail_barang_masuk', 'detail_masuk_id')->onUpdate('cascade')->onDelete('restrict');
            $table->integer('jumlah_colly');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_barang_keluar');
    }
};
