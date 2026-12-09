<?php

namespace Tests\Feature;

use App\Models\JenisMobil;
use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\User;
use App\Services\PenyewaanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenyewaanFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_penyewaan_hingga_pengembalian_dengan_denda(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pelangganUser = User::factory()->create(['role' => 'pelanggan']);

        $pelanggan = Pelanggan::create([
            'user_id' => $pelangganUser->id,
            'nik' => '3201010101010001',
            'no_sim' => 'SIM-3201-0001',
            'alamat' => 'Jl. Merdeka No. 10',
            'telepon' => '081234567801',
        ]);

        $jenis = JenisMobil::create(['nama_jenis' => 'MPV']);

        $mobil = Mobil::create([
            'jenis_mobil_id' => $jenis->id,
            'plat_nomor' => 'B 1234 ABC',
            'merk' => 'Toyota',
            'model' => 'Avanza',
            'tahun' => 2022,
            'tarif_per_hari' => 350000,
            'status' => 'tersedia',
        ]);

        $service = app(PenyewaanService::class);
        $tanggalSewa = now()->subDays(5)->toDateString();

        $penyewaan = $service->buatPenyewaan($pelanggan, [
            'mobil_id' => $mobil->id,
            'tanggal_sewa' => $tanggalSewa,
            'lama_sewa' => 2,
            'deposit' => 500000,
        ]);

        $this->assertSame('menunggu', $penyewaan->status);
        $this->assertSame('700000.00', $penyewaan->total_biaya);
        $this->assertSame('tersedia', $mobil->fresh()->status);

        $service->setujui($penyewaan, $petugas->id);

        $this->assertSame('disetujui', $penyewaan->fresh()->status);
        $this->assertSame('disewa', $mobil->fresh()->status);

        $pengembalian = $service->prosesPengembalian($penyewaan, now()->toDateString());

        $this->assertSame('selesai', $penyewaan->fresh()->status);
        $this->assertSame('tersedia', $mobil->fresh()->status);
        $this->assertSame(3, $pengembalian->hari_terlambat);
        $this->assertSame('525000.00', $pengembalian->denda);
        $this->assertSame('1200000.00', $pengembalian->total_bayar);
    }
}
