<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $pelanggan = $request->user()->pelanggan;

        if (! $pelanggan) {
            return redirect()->route('pelanggan.profil.edit')
                ->with('error', 'Lengkapi profil pelanggan terlebih dahulu.');
        }

        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $totalPenyewaan = $pelanggan->penyewaan()->count();
        $penyewaanAktif = $pelanggan->penyewaan()
            ->whereIn('status', ['menunggu', 'disetujui', 'berjalan'])
            ->count();
        $totalBiayaSelesai = (float) $pelanggan->penyewaan()
            ->where('status', 'selesai')
            ->sum('total_biaya');

        $riwayatTerbaru = $pelanggan->penyewaan()
            ->with(['mobil', 'pengembalian'])
            ->latest()
            ->limit(5)
            ->get();

        $mobilRekomendasi = Mobil::tersedia()
            ->with('jenisMobil')
            ->latest()
            ->limit(3)
            ->get();

        return view('pelanggan.dashboard', compact(
            'pelanggan',
            'mobilTersedia',
            'totalPenyewaan',
            'penyewaanAktif',
            'totalBiayaSelesai',
            'riwayatTerbaru',
            'mobilRekomendasi'
        ));
    }
}
