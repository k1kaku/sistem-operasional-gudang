<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->id('tarif_id');
            $table->enum('kategori_tarif', ['penyimpanan', 'kuli', 'forklift', 'lembur']);
            $table->string('jenis_kendaraan', 50)->nullable();
            $table->string('jenis_lembur', 100)->nullable();
            $table->decimal('nilai_tarif', 15, 2);
            $table->string('satuan', 50);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};
