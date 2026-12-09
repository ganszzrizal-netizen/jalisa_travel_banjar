<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMobil = Mobil::count();
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $mobilDisewa = Mobil::where('status', 'disewa')->count();
        $transaksiHariIni = Penyewaan::whereDate('tanggal_sewa', today())->count();
        $pengajuanMenunggu = Penyewaan::where('status', 'menunggu')->count();
        $pengembalianHariIni = Pengembalian::whereDate('tanggal_kembali_aktual', today())->count();
        $utilisasi = $totalMobil > 0 ? (int) round(($mobilDisewa / $totalMobil) * 100) : 0;

        $pengajuanTerbaru = Penyewaan::with(['pelanggan.user', 'mobil'])
            ->where('status', 'menunggu')
            ->latest()
            ->limit(5)
            ->get();

        $jadwalKembali = Penyewaan::with(['pelanggan.user', 'mobil'])
            ->whereIn('status', ['disetujui', 'berjalan'])
            ->get()
            ->sortBy('tanggal_rencana_kembali')
            ->take(5)
            ->values();

        return view('petugas.dashboard', compact(
            'totalMobil',
            'mobilTersedia',
            'mobilDisewa',
            'transaksiHariIni',
            'pengajuanMenunggu',
            'pengembalianHariIni',
            'utilisasi',
            'pengajuanTerbaru',
            'jadwalKembali'
        ));
    }
}
