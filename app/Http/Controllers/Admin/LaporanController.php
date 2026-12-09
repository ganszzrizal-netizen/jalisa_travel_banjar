<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private function filtered(Request $request): Builder
    {
        return Penyewaan::query()
            ->with(['pelanggan.user', 'mobil', 'petugas', 'pengembalian'])
            ->when($request->filled('tanggal_dari'), fn ($query) => $query->whereDate('tanggal_sewa', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn ($query) => $query->whereDate('tanggal_sewa', '<=', $request->tanggal_sampai))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status));
    }

    public function index(Request $request): View
    {
        $query = $this->filtered($request);

        $penyewaans = (clone $query)->latest()->paginate(15)->withQueryString();
        $totalBiaya = (clone $query)->sum('total_biaya');
        $totalDeposit = (clone $query)->sum('deposit');
        $totalDenda = Pengembalian::whereIn('penyewaan_id', (clone $query)->select('id'))->sum('denda');

        return view('admin.laporan.index', compact(
            'penyewaans',
            'totalBiaya',
            'totalDeposit',
            'totalDenda'
        ));
    }

    public function cetak(Request $request): View
    {
        $query = $this->filtered($request);

        $penyewaans = $query->oldest('tanggal_sewa')->get();
        $totalBiaya = (clone $query)->sum('total_biaya');
        $totalDeposit = (clone $query)->sum('deposit');
        $totalDenda = Pengembalian::whereIn('penyewaan_id', (clone $query)->select('id'))->sum('denda');

        return view('admin.laporan.cetak', compact(
            'penyewaans',
            'totalBiaya',
            'totalDeposit',
            'totalDenda'
        ));
    }
}
