<?php

namespace Database\Seeders;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Penyewaan;
use App\Models\User;
use App\Services\PenyewaanService;
use Illuminate\Database\Seeder;

class PenyewaanSeeder extends Seeder
{
    public function run(): void
    {
        if (Penyewaan::count() > 0) {
            return;
        }

        $service = app(PenyewaanService::class);

        $petugas = User::where('email', 'petugas1@rental.test')->firstOrFail();
        $pelanggan1 = Pelanggan::whereHas('user', fn ($query) => $query->where('email', 'pelanggan1@rental.test'))->firstOrFail();
        $pelanggan2 = Pelanggan::whereHas('user', fn ($query) => $query->where('email', 'pelanggan2@rental.test'))->firstOrFail();
        $pelanggan3 = Pelanggan::whereHas('user', fn ($query) => $query->where('email', 'pelanggan3@rental.test'))->firstOrFail();

        $mobil1 = Mobil::where('plat_nomor', 'B 1234 ABC')->firstOrFail();
        $mobil2 = Mobil::where('plat_nomor', 'B 5678 DEF')->firstOrFail();
        $mobil3 = Mobil::where('plat_nomor', 'B 9012 GHI')->firstOrFail();

        $selesai = $service->buatPenyewaan($pelanggan1, [
            'mobil_id' => $mobil1->id,
            'tanggal_sewa' => now()->subDays(5)->toDateString(),
            'lama_sewa' => 2,
            'deposit' => 500000,
        ]);
        $service->setujui($selesai, $petugas->id);
        $service->mulai($selesai);
        $service->prosesPengembalian($selesai, now()->toDateString());

        $aktif = $service->buatPenyewaan($pelanggan2, [
            'mobil_id' => $mobil2->id,
            'tanggal_sewa' => now()->addDay()->toDateString(),
            'lama_sewa' => 2,
            'deposit' => 500000,
        ]);
        $service->setujui($aktif, $petugas->id);

        $service->buatPenyewaan($pelanggan3, [
            'mobil_id' => $mobil3->id,
            'tanggal_sewa' => now()->addDays(2)->toDateString(),
            'lama_sewa' => 1,
            'deposit' => 500000,
        ]);
    }
}
