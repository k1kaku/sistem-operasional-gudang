<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_keluar', function (Blueprint $table) {
            $table->id('transaksi_keluar_id');
            $table->foreignId('transaksi_masuk_id')->constrained('transaksi_masuk', 'transaksi_masuk_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('akun_id')->constrained('akun', 'akun_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('tarif_kuli_id')->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('tarif_forklift_id')->nullable()->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('tarif_lembur_id')->nullable()->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('set null');

            $table->date('tanggal_keluar');
            $table->string('jenis_kendaraan', 50);
            $table->string('plat_nomor', 20);
            $table->string('no_container', 50)->nullable();
            $table->integer('jumlah_kuli')->default(0);
            $table->boolean('menggunakan_forklift')->default(false);
            $table->string('jenis_lembur', 100)->nullable();

            $table->decimal('biaya_muat', 15, 2)->default(0);
            $table->decimal('biaya_forklift', 15, 2)->default(0);
            $table->decimal('biaya_lembur', 15, 2)->default(0);
            $table->decimal('total_tarif', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_keluar');
    }
};
