<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenyewaanService
{
    public const PERSEN_DENDA = 0.5;

    public function hitungBiayaSewa(Mobil $mobil, int $lamaSewa): float
    {
        return (float) $mobil->tarif_per_hari * $lamaSewa;
    }

    public function hitungTotalDenganDeposit(float $biayaSewa, float $deposit): float
    {
        return $biayaSewa + $deposit;
    }

    public function buatPenyewaan(Pelanggan $pelanggan, array $data): Penyewaan
    {
        return DB::transaction(function () use ($pelanggan, $data) {
            $mobil = Mobil::whereKey($data['mobil_id'])->lockForUpdate()->firstOrFail();

            if ($mobil->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'mobil_id' => 'Mobil tidak tersedia untuk disewa.',
                ]);
            }

            $lamaSewa = (int) $data['lama_sewa'];
            $deposit = (float) ($data['deposit'] ?? 0);
            $biayaSewa = $this->hitungBiayaSewa($mobil, $lamaSewa);

            return Penyewaan::create([
                'pelanggan_id' => $pelanggan->id,
                'mobil_id' => $mobil->id,
                'tanggal_sewa' => $data['tanggal_sewa'],
                'lama_sewa' => $lamaSewa,
                'total_biaya' => $biayaSewa,
                'deposit' => $deposit,
                'status' => 'menunggu',
            ]);
        });
    }

    public function setujui(Penyewaan $penyewaan, int $petugasId): void
    {
        DB::transaction(function () use ($penyewaan, $petugasId) {
            $penyewaan->refresh();

            if ($penyewaan->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan berstatus menunggu yang dapat disetujui.',
                ]);
            }

            $penyewaan->update([
                'status' => 'disetujui',
                'petugas_id' => $petugasId,
            ]);

            $penyewaan->mobil()->update(['status' => 'disewa']);
        });
    }

    public function tolak(Penyewaan $penyewaan, int $petugasId): void
    {
        DB::transaction(function () use ($penyewaan, $petugasId) {
            $penyewaan->refresh();

            if (! in_array($penyewaan->status, ['menunggu', 'disetujui'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Penyewaan ini tidak dapat ditolak.',
                ]);
            }

            $penyewaan->update([
                'status' => 'batal',
                'petugas_id' => $petugasId,
            ]);

            $penyewaan->mobil()->update(['status' => 'tersedia']);
        });
    }

    public function mulai(Penyewaan $penyewaan): void
    {
        $penyewaan->refresh();

        if ($penyewaan->status !== 'disetujui') {
            throw ValidationException::withMessages([
                'status' => 'Penyewaan harus disetujui sebelum dijalankan.',
            ]);
        }

        $penyewaan->update(['status' => 'berjalan']);
    }

    public function hitungDenda(Penyewaan $penyewaan, string $tanggalKembaliAktual): array
    {
        $penyewaan->loadMissing('mobil');

        $rencanaKembali = $penyewaan->tanggal_sewa->copy()->startOfDay()->addDays($penyewaan->lama_sewa);
        $aktual = Carbon::parse($tanggalKembaliAktual)->startOfDay();
        $hariTerlambat = max(0, (int) $rencanaKembali->diffInDays($aktual, false));
        $tarifPerHari = (float) $penyewaan->mobil->tarif_per_hari;
        $denda = $hariTerlambat * ($tarifPerHari * self::PERSEN_DENDA);
        $totalBayar = $this->hitungTotalDenganDeposit((float) $penyewaan->total_biaya, (float) $penyewaan->deposit);

        return [
            'hari_terlambat' => $hariTerlambat,
            'denda' => $denda,
            'total_bayar' => $totalBayar,
        ];
    }

    public function prosesPengembalian(Penyewaan $penyewaan, string $tanggalKembaliAktual): Pengembalian
    {
        return DB::transaction(function () use ($penyewaan, $tanggalKembaliAktual) {
            $penyewaan->refresh();

            if (! in_array($penyewaan->status, ['disetujui', 'berjalan'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Penyewaan ini tidak dapat diproses pengembaliannya.',
                ]);
            }

            $hasil = $this->hitungDenda($penyewaan, $tanggalKembaliAktual);

            $pengembalian = Pengembalian::updateOrCreate(
                ['penyewaan_id' => $penyewaan->id],
                [
                    'tanggal_kembali_aktual' => $tanggalKembaliAktual,
                    'hari_terlambat' => $hasil['hari_terlambat'],
                    'denda' => $hasil['denda'],
                    'total_bayar' => $hasil['total_bayar'],
                ]
            );

            $penyewaan->update(['status' => 'selesai']);
            $penyewaan->mobil()->update(['status' => 'tersedia']);

            return $pengembalian;
        });
    }
}
