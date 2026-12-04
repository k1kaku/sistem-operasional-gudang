<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_masuk', function (Blueprint $table) {
            $table->id('transaksi_masuk_id');
            $table->foreignId('akun_id')->constrained('akun', 'akun_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('customer_id')->constrained('customer', 'customer_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('gudang_id')->constrained('gudang', 'gudang_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('tarif_penyimpanan_id')->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('tarif_kuli_id')->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('tarif_forklift_id')->nullable()->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('tarif_lembur_id')->nullable()->constrained('tarif', 'tarif_id')->onUpdate('cascade')->onDelete('set null');

            $table->date('tanggal_masuk');
            $table->string('jenis_kendaraan', 50);
            $table->string('plat_nomor', 20);
            $table->string('no_container', 50)->nullable();
            $table->integer('jumlah_kuli')->default(0);
            $table->boolean('menggunakan_forklift')->default(false);
            $table->string('jenis_lembur', 100)->nullable();

            $table->decimal('biaya_penyimpanan', 15, 2)->default(0);
            $table->decimal('biaya_bongkar', 15, 2)->default(0);
            $table->decimal('biaya_forklift', 15, 2)->default(0);
            $table->decimal('biaya_lembur', 15, 2)->default(0);
            $table->decimal('total_tarif', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_masuk');
    }
};
