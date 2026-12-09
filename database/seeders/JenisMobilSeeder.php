<?php

namespace Database\Seeders;

use App\Models\JenisMobil;
use Illuminate\Database\Seeder;

class JenisMobilSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['MPV', 'SUV', 'Sedan', 'Hatchback', 'Pickup'] as $namaJenis) {
            JenisMobil::firstOrCreate(['nama_jenis' => $namaJenis]);
        }
    }
}
