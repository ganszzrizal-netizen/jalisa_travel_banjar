<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mobil;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMobil = Mobil::count();
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $mobilDisewa = Mobil::where('status', 'disewa')->count();
        $pendapatanBulanIni = Penyewaan::where('status', 'selesai')
            ->whereMonth('tanggal_sewa', now()->month)
            ->whereYear('tanggal_sewa', now()->year)
            ->sum('total_biaya');

        $pendapatanBulanLalu = Penyewaan::where('status', 'selesai')
            ->whereMonth('tanggal_sewa', now()->copy()->subMonth()->month)
            ->whereYear('tanggal_sewa', now()->copy()->subMonth()->year)
            ->sum('total_biaya');

        $persenPendapatan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100, 1)
            : ($pendapatanBulanIni > 0 ? 100 : 0);

        $penyewaanTerbaru = Penyewaan::with(['pelanggan.user', 'mobil', 'petugas'])
            ->latest()
            ->limit(5)
            ->get();

        $statusCounts = Penyewaan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pendapatanBulanan = collect(range(5, 0))->map(function (int $i) {
            $bulan = now()->copy()->subMonths($i);
            $label = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][$bulan->month - 1];

            return [
                'label' => $label,
                'total' => (float) Penyewaan::where('status', 'selesai')
                    ->whereMonth('tanggal_sewa', $bulan->month)
                    ->whereYear('tanggal_sewa', $bulan->year)
                    ->sum('total_biaya'),
            ];
        })->values();

        $maxPendapatan = max($pendapatanBulanan->pluck('total')->push(1)->all());
        $utilisasi = $totalMobil > 0 ? (int) round(($mobilDisewa / $totalMobil) * 100) : 0;
        $totalPelanggan = DB::table('users')->where('role', 'pelanggan')->count();

        return view('admin.dashboard', compact(
            'totalMobil',
            'mobilTersedia',
            'mobilDisewa',
            'pendapatanBulanIni',
            'pendapatanBulanLalu',
            'persenPendapatan',
            'penyewaanTerbaru',
            'statusCounts',
            'pendapatanBulanan',
            'maxPendapatan',
            'utilisasi',
            'totalPelanggan'
        ));
    }
}
