<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('pembayaran_id');
            // Kardinalitas 0..1: foreign key transaksi_masuk_id unik agar 1 transaksi masuk hanya punya 1 pencatatan pembayaran
            $table->foreignId('transaksi_masuk_id')->unique()->constrained('transaksi_masuk', 'transaksi_masuk_id')->onUpdate('cascade')->onDelete('restrict');
            $table->date('tanggal_pembayaran');
            $table->decimal('jumlah_pembayaran', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
