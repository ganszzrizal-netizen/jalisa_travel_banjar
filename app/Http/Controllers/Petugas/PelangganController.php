<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $pelanggans = Pelanggan::with('user')
            ->withCount('penyewaan')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('nik', 'like', "%{$search}%")
                        ->orWhere('no_sim', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.pelanggan.index', compact('pelanggans'));
    }

    public function show(Pelanggan $pelanggan): View
    {
        $pelanggan->load(['user', 'penyewaan.mobil', 'penyewaan.pengembalian']);

        return view('petugas.pelanggan.show', compact('pelanggan'));
    }
}
