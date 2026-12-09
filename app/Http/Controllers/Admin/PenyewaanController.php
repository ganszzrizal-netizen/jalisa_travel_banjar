<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenyewaanController extends Controller
{
    public function index(Request $request): View
    {
        $penyewaans = Penyewaan::with(['pelanggan.user', 'mobil', 'petugas', 'pengembalian'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('tanggal_dari'), fn ($query) => $query->whereDate('tanggal_sewa', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn ($query) => $query->whereDate('tanggal_sewa', '<=', $request->tanggal_sampai))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->whereHas('pelanggan.user', fn ($user) => $user->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('mobil', fn ($mobil) => $mobil->where('plat_nomor', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.penyewaan.index', compact('penyewaans'));
    }

    public function show(Penyewaan $penyewaan): View
    {
        $penyewaan->load(['pelanggan.user', 'mobil.jenisMobil', 'petugas', 'pengembalian']);

        return view('admin.penyewaan.show', compact('penyewaan'));
    }
}
