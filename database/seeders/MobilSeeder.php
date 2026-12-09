<?php

namespace Database\Seeders;

use App\Models\JenisMobil;
use App\Models\Mobil;
use Illuminate\Database\Seeder;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_jenis' => 'MPV', 'plat_nomor' => 'B 1234 ABC', 'merk' => 'Toyota', 'model' => 'Avanza', 'tahun' => 2022, 'tarif_per_hari' => 350000],
            ['nama_jenis' => 'SUV', 'plat_nomor' => 'B 5678 DEF', 'merk' => 'Honda', 'model' => 'CR-V', 'tahun' => 2023, 'tarif_per_hari' => 600000],
            ['nama_jenis' => 'Sedan', 'plat_nomor' => 'B 9012 GHI', 'merk' => 'Toyota', 'model' => 'Camry', 'tahun' => 2021, 'tarif_per_hari' => 750000],
            ['nama_jenis' => 'Hatchback', 'plat_nomor' => 'B 3456 JKL', 'merk' => 'Suzuki', 'model' => 'Swift', 'tahun' => 2020, 'tarif_per_hari' => 300000],
            ['nama_jenis' => 'Pickup', 'plat_nomor' => 'B 7890 MNO', 'merk' => 'Mitsubishi', 'model' => 'Triton', 'tahun' => 2022, 'tarif_per_hari' => 500000],
        ];

        foreach ($data as $item) {
            $jenis = JenisMobil::where('nama_jenis', $item['nama_jenis'])->firstOrFail();

            Mobil::firstOrCreate(
                ['plat_nomor' => $item['plat_nomor']],
                [
                    'jenis_mobil_id' => $jenis->id,
                    'merk' => $item['merk'],
                    'model' => $item['model'],
                    'tahun' => $item['tahun'],
                    'tarif_per_hari' => $item['tarif_per_hari'],
                    'status' => 'tersedia',
                    'foto' => null,
                ]
            );
        }
    }
}
