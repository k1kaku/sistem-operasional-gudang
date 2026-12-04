<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TransaksiMasuk extends Model
{
    protected $table = 'transaksi_masuk';
    protected $primaryKey = 'transaksi_masuk_id';

    protected $fillable = [
        'akun_id',
        'customer_id',
        'gudang_id',
        'tarif_penyimpanan_id',
        'tarif_kuli_id',
        'tarif_forklift_id',
        'tarif_lembur_id',
        'tanggal_masuk',
        'jenis_kendaraan',
        'plat_nomor',
        'no_container',
        'jumlah_kuli',
        'menggunakan_forklift',
        'jenis_lembur',
        'biaya_penyimpanan',
        'biaya_bongkar',
        'biaya_forklift',
        'biaya_lembur',
        'total_tarif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'menggunakan_forklift' => 'boolean',
            'jumlah_kuli' => 'integer',
            'biaya_penyimpanan' => 'decimal:2',
            'biaya_bongkar' => 'decimal:2',
            'biaya_forklift' => 'decimal:2',
            'biaya_lembur' => 'decimal:2',
            'total_tarif' => 'decimal:2',
        ];
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'akun_id', 'akun_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function gudang(): BelongsTo
    {
        return $this->belongsTo(Gudang::class, 'gudang_id', 'gudang_id');
    }

    public function tarifPenyimpanan(): BelongsTo
    {
        return $this->belongsTo(Tarif::class, 'tarif_penyimpanan_id', 'tarif_id');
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

    public function detailBarangMasuk(): HasMany
    {
        return $this->hasMany(DetailBarangMasuk::class, 'transaksi_masuk_id', 'transaksi_masuk_id');
    }

    public function transaksiKeluar(): HasMany
    {
        return $this->hasMany(TransaksiKeluar::class, 'transaksi_masuk_id', 'transaksi_masuk_id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'transaksi_masuk_id', 'transaksi_masuk_id');
    }

    /**
     * Menghitung tanggal batas cut-off periode penyimpanan berjalan (aturan tanggal 25)
     */
    public function getCutOffDateAttribute(): Carbon
    {
        $tglMasuk = Carbon::parse($this->tanggal_masuk);
        return $tglMasuk->day <= 25 ? $tglMasuk->copy()->day(25) : $tglMasuk->copy()->addMonth()->day(25);
    }

    /**
     * Memeriksa apakah ada transaksi keluar yang melewati batas cut-off
     */
    public function getIsLewatCutOffAttribute(): bool
    {
        $cutOff = $this->cut_off_date;
        return $this->transaksiKeluar->contains(function ($tk) use ($cutOff) {
            return Carbon::parse($tk->tanggal_keluar)->gt($cutOff);
        });
    }

    /**
     * Biaya transaksi masuk awal (Penyimpanan + Bongkar + Forklift/Lembur Masuk)
     */
    public function getTotalBiayaMasukAttribute(): float
    {
        return (float) $this->total_tarif;
    }

    /**
     * Total akumulasi biaya operasional muat dari seluruh transaksi keluar yang terkait
     */
    public function getTotalBiayaKeluarAttribute(): float
    {
        return (float) $this->transaksiKeluar->sum('total_tarif');
    }

    /**
     * Menghitung total sisa tagihan perpanjangan periode penyimpanan (jika keluar lewat cut-off)
     */
    public function getTotalSisaTagihanPerpanjanganAttribute(): float
    {
        if (!$this->is_lewat_cut_off) {
            return 0;
        }

        $biayaPenyimpanan = (float) $this->biaya_penyimpanan;

        return (float) $this->detailBarangMasuk->sum(function ($detail) use ($biayaPenyimpanan) {
            $sisa = $detail->sisa_colly;
            $totalAwal = $detail->jumlah_colly;
            if ($totalAwal <= 0 || $sisa <= 0) {
                return 0;
            }
            $rawTarif = $biayaPenyimpanan / $totalAwal;
            $tarifPerColly = ceil($rawTarif / 100) * 100;
            return $sisa * $tarifPerColly;
        });
    }

    /**
     * Grand Total Tagihan Keseluruhan (Masuk + Semua Keluar + Sisa Tagihan Perpanjangan)
     */
    public function getGrandTotalTagihanAttribute(): float
    {
        return $this->total_biaya_masuk + $this->total_biaya_keluar + $this->total_sisa_tagihan_perpanjangan;
    }

    public function getTotalBiayaAttribute(): float
    {
        return $this->grand_total_tagihan;
    }

    public function getStatusPembayaranAttribute(): string
    {
        return $this->pembayaran ? 'Lunas' : 'Belum Lunas';
    }

    public function getTotalCollyMasukAttribute(): int
    {
        return (int) $this->detailBarangMasuk->sum('jumlah_colly');
    }
}
