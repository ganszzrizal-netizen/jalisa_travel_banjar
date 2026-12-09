<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';

    protected $fillable = [
        'pelanggan_id',
        'mobil_id',
        'petugas_id',
        'tanggal_sewa',
        'lama_sewa',
        'total_biaya',
        'deposit',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sewa' => 'date',
            'lama_sewa' => 'integer',
            'total_biaya' => 'decimal:2',
            'deposit' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function getTanggalRencanaKembaliAttribute(): string
    {
        return $this->tanggal_sewa->copy()->addDays($this->lama_sewa)->format('Y-m-d');
    }
}
