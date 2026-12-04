<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'pembayaran_id';

    protected $fillable = [
        'transaksi_masuk_id',
        'tanggal_pembayaran',
        'jumlah_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembayaran' => 'date',
            'jumlah_pembayaran' => 'decimal:2',
        ];
    }

    public function transaksiMasuk(): BelongsTo
    {
        return $this->belongsTo(TransaksiMasuk::class, 'transaksi_masuk_id', 'transaksi_masuk_id');
    }
}
