<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBarangKeluar extends Model
{
    protected $table = 'detail_barang_keluar';
    protected $primaryKey = 'detail_keluar_id';

    protected $fillable = [
        'transaksi_keluar_id',
        'detail_masuk_id',
        'jumlah_colly',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_colly' => 'integer',
        ];
    }

    public function transaksiKeluar(): BelongsTo
    {
        return $this->belongsTo(TransaksiKeluar::class, 'transaksi_keluar_id', 'transaksi_keluar_id');
    }

    public function detailBarangMasuk(): BelongsTo
    {
        return $this->belongsTo(DetailBarangMasuk::class, 'detail_masuk_id', 'detail_masuk_id');
    }
}
