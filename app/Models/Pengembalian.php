<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'penyewaan_id',
        'tanggal_kembali_aktual',
        'hari_terlambat',
        'denda',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kembali_aktual' => 'date',
            'hari_terlambat' => 'integer',
            'denda' => 'decimal:2',
            'total_bayar' => 'decimal:2',
        ];
    }

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class);
    }
}
