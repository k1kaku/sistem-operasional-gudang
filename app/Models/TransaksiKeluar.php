<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiKeluar extends Model
{
    protected $table = 'transaksi_keluar';
    protected $primaryKey = 'transaksi_keluar_id';

    protected $fillable = [
        'transaksi_masuk_id',
        'akun_id',
        'tarif_kuli_id',
        'tarif_forklift_id',
        'tarif_lembur_id',
        'tanggal_keluar',
        'jenis_kendaraan',
        'plat_nomor',
        'no_container',
        'jumlah_kuli',
        'menggunakan_forklift',
        'jenis_lembur',
        'biaya_muat',
        'biaya_forklift',
        'biaya_lembur',
        'total_tarif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_keluar' => 'date',
            'menggunakan_forklift' => 'boolean',
            'jumlah_kuli' => 'integer',
            'biaya_muat' => 'decimal:2',
            'biaya_forklift' => 'decimal:2',
            'biaya_lembur' => 'decimal:2',
            'total_tarif' => 'decimal:2',
        ];
    }

    public function transaksiMasuk(): BelongsTo
    {
        return $this->belongsTo(TransaksiMasuk::class, 'transaksi_masuk_id', 'transaksi_masuk_id');
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'akun_id', 'akun_id');
    }

    public function tarifKuli(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tarif_kuli_id', 'tarif_id');
    }

    public function tarifForklift(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tarif_forklift_id', 'tarif_id');
    }

    public function tarifLembur(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tarif_lembur_id', 'tarif_id');
    }

    public function detailBarangKeluar(): HasMany
    {
        return $this->hasMany(DetailBarangKeluar::class, 'transaksi_keluar_id', 'transaksi_keluar_id');
    }

    public function getTotalCollyKeluarAttribute(): int
    {
        return (int) $this->detailBarangKeluar->sum('jumlah_colly');
    }
}
