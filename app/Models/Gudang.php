<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gudang extends Model
{
    protected $table = 'gudang';
    protected $primaryKey = 'gudang_id';

    protected $fillable = [
        'no_gudang',
        'status',
    ];

    public function transaksiMasuk(): HasMany
    {
        return $this->hasMany(TransaksiMasuk::class, 'gudang_id', 'gudang_id');
    }
}
