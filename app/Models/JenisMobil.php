<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisMobil extends Model
{
    protected $table = 'jenis_mobil';

    protected $fillable = [
        'nama_jenis',
    ];

    public function mobil(): HasMany
    {
        return $this->hasMany(Mobil::class);
    }
}
