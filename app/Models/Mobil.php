<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mobil extends Model
{
    protected $table = 'mobil';

    protected $fillable = [
        'jenis_mobil_id',
        'plat_nomor',
        'merk',
        'model',
        'tahun',
        'tarif_per_hari',
        'status',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'tarif_per_hari' => 'decimal:2',
        ];
    }

    public function jenisMobil(): BelongsTo
    {
        return $this->belongsTo(JenisMobil::class);
    }

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class);
    }

    public function scopeTersedia(Builder $query): Builder
    {
        return $query->where('status', 'tersedia');
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : 'https://placehold.co/600x400?text=Rental+Mobil';
    }
}
