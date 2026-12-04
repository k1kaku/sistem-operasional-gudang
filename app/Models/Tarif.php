<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarif extends Model
{
    protected $table = 'tarif';
    protected $primaryKey = 'tarif_id';

    protected $fillable = [
        'kategori_tarif',
        'jenis_kendaraan',
        'jenis_lembur',
        'nilai_tarif',
        'satuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'nilai_tarif' => 'decimal:2',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function transaksiMasukPenyimpanan(): HasMany
    {
        return $this->hasMany(TransaksiMasuk::class, 'tarif_penyimpanan_id', 'tarif_id');
    }

    public function transaksiMasukKuli(): HasMany
    {
        return $this->hasMany(TransaksiMasuk::class, 'tarif_kuli_id', 'tarif_id');
    }

    public function transaksiKeluarKuli(): HasMany
    {
        return $this->hasMany(TransaksiKeluar::class, 'tarif_kuli_id', 'tarif_id');
    }
}
