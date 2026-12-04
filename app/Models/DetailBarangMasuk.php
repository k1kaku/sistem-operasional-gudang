<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailBarangMasuk extends Model
{
    protected $table = 'detail_barang_masuk';
    protected $primaryKey = 'detail_masuk_id';

    protected $fillable = [
        'transaksi_masuk_id',
        'barang_id',
        'jumlah_colly',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_colly' => 'integer',
        ];
    }

    public function transaksiMasuk(): BelongsTo
    {
        return $this->belongsTo(TransaksiMasuk::class, 'transaksi_masuk_id', 'transaksi_masuk_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'barang_id');
    }

    public function detailBarangKeluar(): HasMany
    {
        return $this->hasMany(DetailBarangKeluar::class, 'detail_masuk_id', 'detail_masuk_id');
    }

    public function getJumlahKeluarAttribute(): int
    {
        return (int) $this->detailBarangKeluar()->sum('jumlah_colly');
    }

    public function getSisaCollyAttribute(): int
    {
        return max(0, $this->jumlah_colly - $this->jumlah_keluar);
    }
}
